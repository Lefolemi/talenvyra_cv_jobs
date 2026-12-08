import os
import re
import datetime
from typing import List, Optional, Dict

import fitz  # PyMuPDF (Colab Cell 2)
import docx  # python-docx (Colab Cell 2)
import numpy as np
from fastapi import FastAPI, Header, HTTPException
from pydantic import BaseModel
from sentence_transformers import SentenceTransformer
from sklearn.neighbors import NearestNeighbors

app = FastAPI(title="Talenvyra Local NLP Microservice", version="1.0.0")

API_SECRET = os.getenv("NLP_API_KEY", "talenvyra-local-secret-2026")
MODEL_NAME = "sentence-transformers/all-mpnet-base-v2"
mpnet_model = SentenceTransformer(MODEL_NAME)

# Colab Cell 8: Skill Aliases (Extensible Knowledge Graph mapping)
SKILL_ALIASES: Dict[str, List[str]] = {
    "vue": ["vue", "vue.js", "vuejs", "vue 3"],
    "postgresql": ["postgresql", "postgres", "pgsql", "pgvector"],
    "php": ["php", "php 8", "php8"],
    "laravel": ["laravel", "laravel 11", "laravel 12"],
    "docker": ["docker", "docker compose", "containerization"],
    "react": ["react", "reactjs", "react.js", "next.js"],
    "javascript": ["javascript", "js", "es6", "typescript", "ts"],
    "python": ["python", "python 3", "fastapi", "django", "flask"],
    "mysql": ["mysql", "mariadb"],
    "git": ["git", "github", "gitlab"],
    "tailwind": ["tailwind", "tailwindcss", "tailwind css"],
    "rest_api": ["rest api", "restful", "api"],
}


# --- Colab Cell 2: Unified PDF & DOCX Extractor ---
def extract_text(file_path: str) -> str:
    if not os.path.exists(file_path):
        raise FileNotFoundError(f"File not found: {file_path}")

    text = ""
    if file_path.lower().endswith(".pdf"):
        with fitz.open(file_path) as doc:
            for page in doc:
                text += page.get_text("text") + "\n"
    elif file_path.lower().endswith(".docx"):
        doc = docx.Document(file_path)
        for p in doc.paragraphs:
            text += p.text + "\n"
        for table in doc.tables:
            for row in table.rows:
                row_text = [cell.text.strip() for cell in row.cells if cell.text.strip()]
                text += " | ".join(row_text) + "\n"
    else:
        raise ValueError("Unsupported file extension. Only PDF and DOCX are allowed.")

    text = re.sub(r"[ \t]+", " ", text)
    text = re.sub(r"\n{3,}", "\n\n", text)
    return text.strip()


# --- Colab Cell 3: Chunked Long-Document MPNet Encoder (768-dim) ---
def encode_long_document(text: str, chunk_words: int = 220, overlap: int = 40) -> np.ndarray:
    words = text.split()
    if len(words) <= chunk_words:
        return mpnet_model.encode(text, normalize_embeddings=True)

    chunks = []
    step = chunk_words - overlap
    for i in range(0, len(words), step):
        chunks.append(" ".join(words[i : i + chunk_words]))

    chunk_embeddings = mpnet_model.encode(chunks, normalize_embeddings=True)
    pooled = np.mean(chunk_embeddings, axis=0)
    norm = np.linalg.norm(pooled)
    return pooled / norm if norm > 0 else pooled


# --- Colab Cell 7 & 8: Rule-Based Experience & Skill Extraction ---
def extract_experience_years(text: str) -> int:
    text_lower = text.lower()
    explicit = [int(y) for y in re.findall(r"(\d+)\+?\s*(?:years?|tahun)", text_lower)]

    current_year = datetime.datetime.now().year
    ranges = re.findall(r"(20\d{2})\s*[-–—to]+\s*(20\d{2}|present|sekarang|current|now)", text_lower)

    span_years = 0
    if ranges:
        start_years = [int(r[0]) for r in ranges]
        end_years = [current_year if not r[1].isdigit() else int(r[1]) for r in ranges]
        span_years = max(0, max(end_years) - min(start_years))

    return max(explicit + [span_years])


def rule_based_extract(text: str, required_skills: List[str], min_years: int = 0) -> dict:
    text_lower = text.lower()
    matched = []
    detected_all = []

    # Detect all known skills in CV
    for canonical, variants in SKILL_ALIASES.items():
        if any(re.search(r"(?<!\w)" + re.escape(v) + r"(?!\w)", text_lower) for v in variants):
            detected_all.append(canonical)

    # Match against job's required skills
    for skill in required_skills:
        variants = SKILL_ALIASES.get(skill.lower(), [skill.lower()])
        if any(re.search(r"(?<!\w)" + re.escape(v) + r"(?!\w)", text_lower) for v in variants):
            matched.append(skill)

    years = extract_experience_years(text)
    skill_ratio = len(matched) / max(len(required_skills), 1) if required_skills else 1.0
    meets_min_exp = years >= min_years

    return {
        "detected_skills": detected_all,
        "matched_skills": matched,
        "missing_skills": [s for s in required_skills if s not in matched],
        "skill_coverage": round(skill_ratio, 4),
        "experience_years": years,
        "meets_min_exp": meets_min_exp,
    }


# --- API Schemas ---
class EmbedRequest(BaseModel):
    text: str


class ProcessCvRequest(BaseModel):
    file_path: str
    required_skills: Optional[List[str]] = []
    min_years: Optional[int] = 0


class KnnLookalikeRequest(BaseModel):
    target_embedding: List[float]
    candidate_ids: List[int]
    candidate_embeddings: List[List[float]]
    k: int = 3


def verify_token(x_api_key: Optional[str]):
    if x_api_key != API_SECRET:
        raise HTTPException(status_code=401, detail="Unauthorized internal API access")


@app.get("/health")
def health():
    return {"status": "ok", "model": MODEL_NAME, "dimensions": 768}


@app.post("/embed")
def embed_job_description(payload: EmbedRequest, x_api_key: Optional[str] = Header(None)):
    verify_token(x_api_key)
    vec = encode_long_document(payload.text)
    return {"embedding": [round(float(v), 6) for v in vec]}


@app.post("/process-cv")
def process_cv(payload: ProcessCvRequest, x_api_key: Optional[str] = Header(None)):
    verify_token(x_api_key)
    try:
        raw_text = extract_text(payload.file_path)
    except Exception as e:
        raise HTTPException(status_code=422, detail=str(e))

    if not raw_text:
        raise HTTPException(status_code=422, detail="No extractable text found in document.")

    extracted = rule_based_extract(raw_text, payload.required_skills or [], payload.min_years or 0)
    vec = encode_long_document(raw_text)

    return {
        "raw_text": raw_text,
        "extracted_data": extracted,
        "embedding": [round(float(v), 6) for v in vec],
    }


@app.post("/knn-lookalikes")
def knn_lookalikes(payload: KnnLookalikeRequest, x_api_key: Optional[str] = Header(None)):
    verify_token(x_api_key)
    if len(payload.candidate_embeddings) < 2:
        return {"neighbors": []}

    matrix = np.array(payload.candidate_embeddings, dtype=np.float32)
    k = min(payload.k, len(matrix))
    knn = NearestNeighbors(n_neighbors=k, metric="cosine")
    knn.fit(matrix)

    distances, indices = knn.kneighbors([np.array(payload.target_embedding, dtype=np.float32)])
    neighbors = [
        {
            "application_id": payload.candidate_ids[int(idx)],
            "similarity_pct": round((1.0 - float(dist)) * 100, 2),
        }
        for dist, idx in zip(distances[0], indices[0])
    ]
    return {"neighbors": neighbors}