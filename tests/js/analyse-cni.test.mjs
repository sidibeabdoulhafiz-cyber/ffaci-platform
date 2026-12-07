// Run: node --test tests/js
// Fictitious identities only; the texts imitate what the OCR returns for a CNI.
import { test } from 'node:test'
import assert from 'node:assert/strict'
import { analyserTexte } from '../../resources/js/cni/analyse.js'

const maintenant = new Date('2026-12-09')

test('clean front of a biometric CNI', () => {
    const r = analyserTexte(`UBLIQUE DE CÔTE D'IVOIRE
CARTE NATIONALE D'IDENTITÉ
n° CI001234567
Prénom(s)
AMINATA MARIE
Nom
KOUASSI
Date de Naissance Sexe Taille Nationalité
02/09/1998 F 1,64 IVOIRIENNE
Lieu de Naissance
BOUAKE COMMUNE (CIV)
Date d'expiration
11/03/2032 123456`, maintenant)
    assert.equal(r.numero_cni, 'CI001234567')
    assert.equal(r.prenom, 'AMINATA MARIE')
    assert.equal(r.nom, 'KOUASSI')
    assert.equal(r.date_naissance, '1998-09-02')
    assert.equal(r.sexe, 'femme')
})

test('noisy OCR: look-alike letters, stray symbols, values on the label line', () => {
    const r = analyserTexte(`n° Cl0O7654321 _
Prenom(s) YAO JEAN-BAPTISTE
~ Nom : TRAORE ,
Date de Naissance Sexe Taille Nationalite
15/O6/1985 M 1,80 IVOIRIENNE
Lieu de Naissance ABIDJAN
Date d'expiration 01/01/2031`, maintenant)
    assert.equal(r.numero_cni, 'CI007654321')
    assert.equal(r.prenom, 'YAO JEAN-BAPTISTE')
    assert.equal(r.nom, 'TRAORE')
    assert.equal(r.date_naissance, '1985-06-15')
    assert.equal(r.sexe, 'homme')
})

test('expiry date is never taken as the birth date', () => {
    const r = analyserTexte(`Nom
DIALLO
Date d'expiration
17/08/2033`, maintenant)
    assert.equal(r.date_naissance, null)
})

test('back of the card: machine-readable zone', () => {
    const r = analyserTexte(`IDCIVCI001234567<<<<<<<<<<<<<<<
9809026F3203115CIV<<<<<<<<<<<4
KOUASSI<<AMINATA<MARIE<<<<<<<<`, maintenant)
    assert.equal(r.nom, 'KOUASSI')
    assert.equal(r.prenom, 'AMINATA MARIE')
    assert.equal(r.date_naissance, '1998-09-02')
    assert.equal(r.sexe, 'femme')
    assert.equal(r.numero_cni, 'CI001234567')
})
