// Reads the text recognised on an Ivorian national ID card (CNI) and extracts
// the registration fields. Pure functions: no browser API, testable with Node.
//
// Front of the biometric CNI, top to bottom:
//   n° CI000000000
//   Prénom(s)            <value on the next line>
//   Nom                  <value on the next line>
//   Date de Naissance  Sexe  Taille  Nationalité
//   DD/MM/YYYY          M|F   1,73    IVOIRIENNE
//   Lieu de Naissance    <value>
//   Date d'expiration    DD/MM/YYYY   <6 digits>
// Back: a 3-line machine-readable zone (MRZ) "IDCIV…", read as a fallback.

const sansAccents = (s) => s.normalize('NFD').replace(/[̀-ͯ]/g, '')

/** Upper-case, no accents, OCR look-alikes unified, single spaces. */
export function normaliser(ligne) {
    return sansAccents(ligne)
        .toUpperCase()
        .replace(/[|¦]/g, 'I')
        .replace(/\s+/g, ' ')
        .trim()
}

// Labels as they may come out of the OCR (missing or swapped letters are common).
const LIBELLES = {
    prenom: /\bP\s?R\s?[EÉ]?\s?N\s?[O0Q]\s?M\s?S?\b|\bPRENOM|\bPRENO|\bRENOM\(/,
    nom: /^[^A-Z0-9]{0,3}N\s?[O0Q]\s?M\b(?!\s*\()/,
    naissance: /NAISS|NAIS\s?SANCE|DATE DE N/,
    sexe: /\bSE\s?X\s?E\b/,
    lieu: /\bLIEU\b/,
    expiration: /EXPIR/,
    nationalite: /NATIONAL/,
    entete: /REPUBLIQUE|CARTE NATIONALE|IDENTITE|COTE D.?IVOIRE/,
}

const estLibelle = (n) => Object.values(LIBELLES).some((re) => re.test(n))

/** Digits that OCR often reads as letters. */
const chiffres = (s) => s.replace(/[OoQD]/g, '0').replace(/[Il|!]/g, '1').replace(/[Ss]/g, '5').replace(/B/g, '8').replace(/Z/g, '2').replace(/G/g, '6')

/** Keeps a plausible name: letters, spaces, hyphens, apostrophes. */
export function nettoyerNom(valeur) {
    if (!valeur) return null
    const propre = sansAccents(valeur)
        .toUpperCase()
        .replace(/[0-9]/g, '')
        .replace(/[^A-Z' -]/g, ' ')
        .replace(/\s+/g, ' ')
        .replace(/^[ '-]+|[ '-]+$/g, '')
    // Drop 1-letter crumbs at both ends ("I SIDIBE" → "SIDIBE").
    const mots = propre.split(' ').filter((m, i, t) => m.length > 1 || (i > 0 && i < t.length - 1))
    const resultat = mots.join(' ')
    if (resultat.replace(/[^A-Z]/g, '').length < 2) return null
    if (estLibelle(resultat)) return null
    return resultat
}

/** Value written on the label line itself, or on the next useful line. */
function valeurApres(lignes, i, re) {
    const surPlace = normaliser(lignes[i]).replace(re, '').replace(/^[\s(S):.\-]+/, '')
    const directe = nettoyerNom(surPlace)
    if (directe && directe.length >= 2 && !/\bS\b$/.test(directe)) return directe
    for (let j = i + 1; j < Math.min(lignes.length, i + 3); j++) {
        const n = normaliser(lignes[j])
        if (!n || estLibelle(n)) continue
        const v = nettoyerNom(lignes[j])
        if (v) return v
    }
    return null
}

/** DD/MM/YYYY → YYYY-MM-DD, or null if not a real date. */
function date(j, m, a) {
    const [jj, mm, aa] = [chiffres(j), chiffres(m), chiffres(a)].map(Number)
    if (!(jj >= 1 && jj <= 31 && mm >= 1 && mm <= 12 && aa >= 1900 && aa <= 2100)) return null
    const d = new Date(Date.UTC(aa, mm - 1, jj))
    if (d.getUTCDate() !== jj) return null
    return `${aa}-${String(mm).padStart(2, '0')}-${String(jj).padStart(2, '0')}`
}

const RE_DATE = /([0-9OoQDIl|SB]{2})\s?[\/.\-,]\s?([0-9OoQDIl|SB]{2})\s?[\/.\-,]\s?([0-9OoQDIl|SB]{4})/g

function toutesLesDates(texte) {
    return [...texte.matchAll(RE_DATE)].map((m) => date(m[1], m[2], m[3])).filter(Boolean)
}

/** Birth date: not in the future, at least 3 years ago, not older than 110. */
function plausibleNaissance(iso, maintenant) {
    const annee = Number(iso.slice(0, 4))
    return annee <= maintenant.getFullYear() - 3 && annee >= maintenant.getFullYear() - 110
}

function numeroCni(texte) {
    // Biometric CNI: CI + 9 digits ("CI", "C1", "Cl"… depending on the OCR).
    const n = normaliser(texte).replace(/N\s?[°ºO0]\s?/g, ' ')
    const m = n.match(/\bC\s?[I1L!T]\s?([0-9OQDSBIL ]{9,12})/)
    if (m) {
        const num = chiffres(m[1].replace(/\s/g, '')).replace(/\D/g, '')
        if (num.length >= 9) return 'CI' + num.slice(0, 9)
    }
    // Older card: C followed by 10 digits, sometimes spaced (C 0123 4567 89).
    const ancien = n.match(/\bC\s?(\d{4}\s?\d{4}\s?\d{2})\b/)
    return ancien ? 'C' + ancien[1].replace(/\s/g, '') : null
}

/** Machine-readable zone on the back of the card (TD1, 3 × 30 characters). */
export function lireMrz(lignes, maintenant = new Date()) {
    const mrz = lignes
        .map((l) => normaliser(l).replace(/\s/g, '').replace(/[«‹]/g, '<'))
        .filter((l) => (l.match(/</g) || []).length >= 3 && l.length >= 20)
    if (mrz.length < 2) return null

    const resultat = {}
    const l1 = mrz.find((l) => /^I[DC<]?CIV/.test(l) || l.startsWith('ID'))
    if (l1) {
        const m = l1.match(/CIV([A-Z0-9<]{9,12})/)
        if (m) {
            const brut = m[1].replace(/</g, '')
            resultat.numero_cni = /^C[I1]/.test(brut) ? 'CI' + chiffres(brut.slice(2)).replace(/\D/g, '').slice(0, 9) : brut
        }
    }
    const l2 = mrz.find((l) => /^[0-9OQDSBIL]{7}[MF<]/.test(l))
    if (l2) {
        const aa = Number(chiffres(l2.slice(0, 2)))
        const mm = chiffres(l2.slice(2, 4))
        const jj = chiffres(l2.slice(4, 6))
        const siecle = 2000 + aa > maintenant.getFullYear() ? 1900 : 2000
        const d = date(jj, mm, String(siecle + aa))
        if (d) resultat.date_naissance = d
        const sexe = l2.charAt(7)
        if (sexe === 'M') resultat.sexe = 'homme'
        if (sexe === 'F') resultat.sexe = 'femme'
    }
    const l3 = mrz.find((l) => /^[A-Z]+<<[A-Z]/.test(l))
    if (l3) {
        const [nom, prenoms] = l3.split('<<')
        resultat.nom = nettoyerNom(nom.replace(/</g, ' '))
        resultat.prenom = nettoyerNom((prenoms || '').replace(/</g, ' '))
    }
    return Object.keys(resultat).length ? resultat : null
}

/**
 * @param {string} texte  raw OCR text (one line per line of the card)
 * @returns {{nom:?string, prenom:?string, date_naissance:?string, sexe:?string, numero_cni:?string, trouves:number}}
 */
export function analyserTexte(texte, maintenant = new Date()) {
    const lignes = String(texte || '').split(/\r?\n/).map((l) => l.trim()).filter(Boolean)
    const r = { nom: null, prenom: null, date_naissance: null, sexe: null, numero_cni: null }

    lignes.forEach((ligne, i) => {
        const n = normaliser(ligne)
        if (!r.prenom && LIBELLES.prenom.test(n)) {
            r.prenom = valeurApres(lignes, i, LIBELLES.prenom)
        } else if (!r.nom && LIBELLES.nom.test(n) && !LIBELLES.prenom.test(n)) {
            r.nom = valeurApres(lignes, i, LIBELLES.nom)
        }

        // Header "Date de Naissance  Sexe  Taille  Nationalité" → values on the next line.
        if (LIBELLES.naissance.test(n) && !LIBELLES.lieu.test(n)) {
            const suite = [n, normaliser(lignes[i + 1] || ''), normaliser(lignes[i + 2] || '')].join(' ')
            const d = toutesLesDates(suite).find((x) => plausibleNaissance(x, maintenant))
            if (d && !r.date_naissance) r.date_naissance = d
            const s = suite.match(/\d{4}\s*([MF])\b/) || (LIBELLES.sexe.test(n) && normaliser(lignes[i + 1] || '').match(/(?:^|\s)([MF])(?:\s|$)/))
            if (s && !r.sexe) r.sexe = s[1] === 'F' ? 'femme' : 'homme'
        }
        if (!r.sexe && /\bFEMININ\b/.test(n)) r.sexe = 'femme'
        if (!r.sexe && /\bMASCULIN\b/.test(n)) r.sexe = 'homme'
    })

    // Safety nets for layouts the labels did not catch.
    r.numero_cni = numeroCni(lignes.join('\n'))
    if (!r.date_naissance) {
        r.date_naissance = toutesLesDates(lignes.join('\n')).find((x) => plausibleNaissance(x, maintenant)) || null
    }
    if (!r.sexe) {
        const m = normaliser(lignes.join(' ')).match(/\d{2}\/\d{2}\/\d{4}\s+([MF])\s+\d[,.]\d{2}/)
        if (m) r.sexe = m[1] === 'F' ? 'femme' : 'homme'
    }

    // Back of the card: the MRZ completes anything still missing.
    const mrz = lireMrz(lignes, maintenant)
    if (mrz) for (const k of Object.keys(r)) if (!r[k] && mrz[k]) r[k] = mrz[k]

    r.trouves = Object.values(r).filter(Boolean).length
    return r
}
