// Reads a photo of a CNI in the visitor's browser: the image never leaves the phone.
// Loaded only when the visitor chooses the scan (separate bundle).
import { createWorker } from 'tesseract.js'
import { analyserTexte } from './analyse.js'

/**
 * Loads the photo the right way up and at a size the OCR likes (~1800 px wide).
 * @returns {HTMLCanvasElement}
 */
async function charger(fichier) {
    const image = await createImageBitmap(fichier, { imageOrientation: 'from-image' })
    const echelle = Math.min(2.5, Math.max(1, 1800 / image.width))
    const canvas = document.createElement('canvas')
    canvas.width = Math.round(image.width * echelle)
    canvas.height = Math.round(image.height * echelle)
    const ctx = canvas.getContext('2d', { willReadFrequently: true })
    ctx.imageSmoothingQuality = 'high'
    ctx.drawImage(image, 0, 0, canvas.width, canvas.height)
    image.close?.()
    return canvas
}

/**
 * The card's text is dark and neutral, its background pastel and coloured.
 * Taking the brightest channel of each pixel makes the coloured background
 * almost white while the text stays dark; a threshold then keeps only the text.
 * mode 'net' = black and white (Otsu), 'doux' = contrast only.
 */
function preparer(source, mode) {
    const canvas = document.createElement('canvas')
    canvas.width = source.width
    canvas.height = source.height
    const ctx = canvas.getContext('2d', { willReadFrequently: true })
    ctx.drawImage(source, 0, 0)
    const img = ctx.getImageData(0, 0, canvas.width, canvas.height)
    const d = img.data
    const gris = new Uint8ClampedArray(d.length / 4)
    const histo = new Uint32Array(256)

    for (let i = 0, p = 0; i < d.length; i += 4, p++) {
        const v = Math.max(d[i], d[i + 1], d[i + 2])
        gris[p] = v
        histo[v]++
    }

    // Contrast stretch between the 2nd and 98th percentiles.
    const total = gris.length
    let cumul = 0, bas = 0, haut = 255
    for (let v = 0; v < 256; v++) { cumul += histo[v]; if (cumul >= total * 0.02) { bas = v; break } }
    cumul = 0
    for (let v = 255; v >= 0; v--) { cumul += histo[v]; if (cumul >= total * 0.02) { haut = v; break } }
    const etendue = Math.max(1, haut - bas)

    let seuil = 128
    if (mode === 'net') {
        // Otsu threshold on the stretched values.
        const h2 = new Uint32Array(256)
        for (let p = 0; p < total; p++) h2[Math.min(255, Math.max(0, ((gris[p] - bas) * 255) / etendue)) | 0]++
        let somme = 0
        for (let v = 0; v < 256; v++) somme += v * h2[v]
        let sommeB = 0, poidsB = 0, max = 0
        for (let v = 0; v < 256; v++) {
            poidsB += h2[v]
            if (!poidsB) continue
            const poidsF = total - poidsB
            if (!poidsF) break
            sommeB += v * h2[v]
            const mB = sommeB / poidsB, mF = (somme - sommeB) / poidsF
            const entre = poidsB * poidsF * (mB - mF) ** 2
            if (entre > max) { max = entre; seuil = v }
        }
    }

    for (let i = 0, p = 0; i < d.length; i += 4, p++) {
        let v = ((gris[p] - bas) * 255) / etendue
        if (mode === 'net') v = v > seuil ? 255 : 0
        d[i] = d[i + 1] = d[i + 2] = v
    }
    ctx.putImageData(img, 0, 0)
    return canvas
}

let travailleur = null

async function obtenirTravailleur(progression) {
    if (!travailleur) {
        travailleur = await createWorker('fra', 1, {
            logger: (m) => {
                if (m.status === 'recognizing text') progression?.(0.35 + m.progress * 0.6, 'Lecture de la carte…')
                else if (/loading|initializ/.test(m.status)) progression?.(0.05 + (m.progress || 0) * 0.25, 'Préparation de la lecture…')
            },
        })
        await travailleur.setParameters({
            tessedit_pageseg_mode: '6',      // a uniform block of text, as on the card
            preserve_interword_spaces: '1',
            user_defined_dpi: '300',
        })
    }
    return travailleur
}

/** Keeps what the first pass found and fills the gaps with the second. */
function fusionner(a, b) {
    const r = { ...a }
    for (const k of ['nom', 'prenom', 'date_naissance', 'sexe', 'numero_cni']) if (!r[k] && b[k]) r[k] = b[k]
    r.trouves = ['nom', 'prenom', 'date_naissance', 'sexe', 'numero_cni'].filter((k) => r[k]).length
    return r
}

/**
 * @param {File} fichier photo of the card
 * @param {(part:number, message:string)=>void} progression 0..1
 */
export async function lireCni(fichier, progression = () => {}) {
    progression(0.02, 'Ouverture de la photo…')
    const photo = await charger(fichier)
    const worker = await obtenirTravailleur(progression)

    // First pass on the black-and-white version (best on the pastel background).
    progression(0.32, 'Lecture de la carte…')
    let resultat = analyserTexte((await worker.recognize(preparer(photo, 'net'))).data.text)

    // Second pass only if something important is missing.
    if (!resultat.nom || !resultat.prenom || !resultat.date_naissance) {
        progression(0.7, 'Vérification…')
        resultat = fusionner(resultat, analyserTexte((await worker.recognize(preparer(photo, 'doux'))).data.text))
    }

    progression(1, 'Terminé')
    return resultat
}
