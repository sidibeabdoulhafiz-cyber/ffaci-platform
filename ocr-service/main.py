from fastapi import FastAPI, File, UploadFile, HTTPException
from paddleocr import PaddleOCR
import numpy as np
import cv2
import re

app = FastAPI()
ocr = PaddleOCR(use_angle_cls=True, lang='fr', show_log=False)

@app.get("/health")
def health():
    return {"status": "ok"}

@app.post("/ocr")
async def analyser_image(file: UploadFile = File(...)):
    try:
        contenu = await file.read()
        img_array = np.frombuffer(contenu, np.uint8)
        img = cv2.imdecode(img_array, cv2.IMREAD_COLOR)

        if img is None:
            raise HTTPException(status_code=400, detail="Image illisible")

        # Prétraitement : améliore la lisibilité pour les CNI plastifiées
        img_gray = cv2.cvtColor(img, cv2.COLOR_BGR2GRAY)
        img_denoised = cv2.fastNlMeansDenoising(img_gray, h=10)
        _, img_thresh = cv2.threshold(img_denoised, 0, 255, cv2.THRESH_BINARY + cv2.THRESH_OTSU)
        img_final = cv2.cvtColor(img_thresh, cv2.COLOR_GRAY2BGR)

        resultats = ocr.ocr(img_final, cls=True)

        lignes = []
        blocs = []  # avec coordonnées pour détecter les colonnes

        if resultats and resultats[0]:
            # Trier par position verticale (coordonnée Y du coin supérieur gauche)
            elements = sorted(resultats[0], key=lambda x: x[0][0][1])

            for element in elements:
                coords = element[0]
                texte = element[1][0].strip()
                confiance = element[1][1]

                if texte and confiance > 0.5:
                    y_centre = (coords[0][1] + coords[2][1]) / 2
                    x_gauche = coords[0][0]
                    lignes.append(texte)
                    blocs.append({
                        "texte": texte,
                        "y": round(y_centre, 1),
                        "x": round(x_gauche, 1),
                        "confiance": round(confiance, 3)
                    })

        # Regroupe les blocs sur la même ligne horizontale (tolérance 15px)
        lignes_groupees = grouper_par_ligne(blocs)

        return {
            "lignes": lignes,                    # liste simple pour compatibilité
            "lignes_groupees": lignes_groupees,  # structure enrichie pour le parser
            "texte": " | ".join(lignes),         # texte brut concatené
            "total_blocs": len(blocs)
        }

    except Exception as e:
        raise HTTPException(status_code=500, detail=str(e))


def grouper_par_ligne(blocs: list, tolerance: int = 15) -> list:
    if not blocs:
        return []

    groupes = []
    blocs_tries = sorted(blocs, key=lambda b: b["y"])
    groupe_actuel = [blocs_tries[0]]

    for bloc in blocs_tries[1:]:
        y_moyen_groupe = sum(b["y"] for b in groupe_actuel) / len(groupe_actuel)
        if abs(bloc["y"] - y_moyen_groupe) <= tolerance:
            groupe_actuel.append(bloc)
        else:
            groupes.append(sorted(groupe_actuel, key=lambda b: b["x"]))
            groupe_actuel = [bloc]

    groupes.append(sorted(groupe_actuel, key=lambda b: b["x"]))

    return [
        {
            "y": round(sum(b["y"] for b in g) / len(g), 1),
            "textes": [b["texte"] for b in g],
            "ligne_complete": " ".join(b["texte"] for b in g)
        }
        for g in groupes
    ]