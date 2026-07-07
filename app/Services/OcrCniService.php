<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class OcrCniService
{
    private string $ocrServiceUrl;

    public function __construct()
    {
        $this->ocrServiceUrl = config('services.ocr_cni.url', 'http://127.0.0.1:8001');
    }

    public function analyser(UploadedFile $image): array
    {
        try {
            $lignes = $this->extraireLignes($image);

            if (empty($lignes)) {
                return ['success' => false, 'error' => 'image_illisible'];
            }

            $donnees = $this->parserLignesCni($lignes);

            if (! $donnees['nom'] || ! $donnees['prenom']) {
                return ['success' => false, 'error' => 'informations_incompletes', 'data' => $donnees];
            }

            return ['success' => true, 'data' => $donnees];
        } catch (\Throwable $e) {
            Log::warning('Échec analyse OCR CNI', ['message' => $e->getMessage()]);
            return ['success' => false, 'error' => 'echec_analyse'];
        }
    }

    /**
     * Appelle le micro-service PaddleOCR local et retourne les lignes détectées.
     */
    private function extraireLignes(UploadedFile $image): array
    {
        $response = Http::timeout(30)
            ->attach('file', file_get_contents($image->getRealPath()), $image->getClientOriginalName())
            ->post("{$this->ocrServiceUrl}/ocr");

        if (! $response->successful()) {
            throw new \RuntimeException('Erreur service OCR : ' . $response->body());
        }

        $lignesGroupees = $response->json('lignes_groupees') ?? [];

        if (! empty($lignesGroupees)) {
            // Reconstruit une ligne "physique" complète par regroupement visuel
            // (ex: "n° CI006043068", "Date de Naissance Sexe Taille Nationalité").
            // C'est cette structure dont dépend parserLignesCni().
            return array_map(fn(array $groupe) => $groupe['ligne_complete'], $lignesGroupees);
        }

        // Repli sur l'ancien format plat si le service ne renvoie pas lignes_groupees
        return $response->json('lignes') ?? [];
    }
    /**
     * Parse les lignes détectées selon la mise en page réelle d'une CNI ivoirienne :
     * les labels et valeurs sont souvent sur des lignes séparées, parfois en colonnes.
     */
    private function parserLignesCni(array $lignes): array
    {
        // Normalise : supprime accents + met en minuscule pour la recherche de labels
        $normaliser = fn(string $s) => strtolower(preg_replace(
            '/[\x{0300}-\x{036f}]/u',
            '',
            \Normalizer::normalize($s, \Normalizer::FORM_D) ?: $s
        ));

        $nom = null;
        $prenom = null;
        $dateNaissance = null;
        $sexe = null;
        $numeroCni = null;

        foreach ($lignes as $i => $ligne) {
            $ligneNorm = $normaliser($ligne);

            // Numéro CNI — cherche directement dans la ligne courante
            if (! $numeroCni) {
                // Le "CI" peut être mal lu : C1, Cl, CI — et le n° peut être absent/collé
                if (preg_match('/\bn\s*[°ºo0øO]?\s*[:.]?\s*(C[I1l]\s*\d{6,12})\b/iu', $ligne, $m)) {
                    $numeroCni = 'CI' . preg_replace('/\D/', '', $m[1]);
                } elseif (preg_match('/\b(C[I1l]\s*\d{6,12})\b/iu', $ligne, $m)) {
                    $numeroCni = 'CI' . preg_replace('/\D/', '', $m[1]);
                }
            }
            // --- Prénom(s) : label sur une ligne, valeur sur la suivante ---
            if (! $prenom && str_contains($ligneNorm, 'prenom')) {
                $prenom = $this->ligneSuivanteUtile($lignes, $i);
            }

            // --- Nom : attention à ne pas capturer "Prénom" qui contient aussi une notion de nom ---
            if (! $nom && preg_match('/\bnom\b/', $ligneNorm) && ! str_contains($ligneNorm, 'prenom')) {
                $nom = $this->ligneSuivanteUtile($lignes, $i);
            }

            // --- Ligne d'en-tête contenant à la fois "naissance" et "sexe" → colonnes Date/Sexe/Taille/Nationalité ---
            if ((! $dateNaissance || ! $sexe) && str_contains($ligneNorm, 'naissance') && str_contains($ligneNorm, 'sexe')) {
                $ligneValeurs = $this->ligneSuivanteUtile($lignes, $i);

                if ($ligneValeurs) {
                    if (preg_match('/(\d{2})[\/\-\.](\d{2})[\/\-\.](\d{4})/', $ligneValeurs, $m)) {
                        $dateNaissance = "{$m[3]}-{$m[2]}-{$m[1]}";
                    }
                    if (preg_match('/\b(M|F)\b/', $ligneValeurs, $m)) {
                        $sexe = $m[1] === 'F' ? 'femme' : 'homme';
                    }
                }
            }
        }

        // --- Filet de sécurité : si la date/sexe n'ont pas été trouvés via l'en-tête colonnes,
        // on cherche n'importe où dans les lignes (mise en page alternative) ---
        if (! $dateNaissance || ! $sexe) {
            foreach ($lignes as $ligne) {
                if (! $dateNaissance && preg_match('/(\d{2})[\/\-\.](\d{2})[\/\-\.](\d{4})/', $ligne, $m)) {
                    $dateNaissance = "{$m[3]}-{$m[2]}-{$m[1]}";
                }
                if (! $sexe && preg_match('/\b(SEXE\s*[:\/]?\s*)?(M|F)\b/i', $ligne, $m) && strlen(trim($ligne)) < 15) {
                    $sexe = strtoupper($m[2]) === 'F' ? 'femme' : 'homme';
                }
            }
        }

        return [
            'nom' => $nom,
            'prenom' => $prenom,
            'date_naissance' => $dateNaissance,
            'sexe' => $sexe,
            'numero_cni' => $numeroCni,
        ];
    }

    /**
     * Retourne la prochaine ligne non vide après l'index donné (la valeur suit souvent
     * immédiatement le label sur la ligne d'après).
     */
    private function ligneSuivanteUtile(array $lignes, int $indexActuel): ?string
    {
        for ($j = $indexActuel + 1; $j < count($lignes); $j++) {
            $candidate = trim($lignes[$j]);
            if ($candidate !== '') {
                return $candidate;
            }
        }
        return null;
    }
}
