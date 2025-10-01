import sys
import os
import docx2txt
import PyPDF2
import re

def extract_text(file_path):
    text = ""
    ext = os.path.splitext(file_path)[1].lower()
    if ext == ".docx":
        text = docx2txt.process(file_path)
    elif ext == ".pdf":
        with open(file_path, "rb") as f:
            reader = PyPDF2.PdfReader(f)
            for page in reader.pages:
                page_text = page.extract_text()
                if page_text:
                    text += page_text + " "
    return text.lower()

def generate_score(resume_text, keywords_input):
    input_keywords = [kw.strip().lower() for kw in keywords_input.split(",") if kw.strip()]
    
    # Base keyword scoring
    keyword_weights = {}
    for kw in input_keywords:
        if kw in ["python","ml","machine learning","ai","django","flask"]:
            keyword_weights[kw] = 15
        elif kw in ["sql","php","javascript","html","css"]:
            keyword_weights[kw] = 10
        else:
            keyword_weights[kw] = 5

    synonyms = {
        "ml": ["machine learning"],
        "ai": ["artificial intelligence"],
        "js": ["javascript"]
    }

    score = 0
    for kw, weight in keyword_weights.items():
        count = len(re.findall(r'\b'+re.escape(kw)+r'\b', resume_text))
        score += count * weight
        if kw in synonyms:
            for syn in synonyms[kw]:
                count_syn = len(re.findall(r'\b'+re.escape(syn)+r'\b', resume_text))
                score += count_syn * weight

    # ✅ Additional Advanced Scoring

    # 1. Experience Keywords
    experience_keywords = ["1 year","2 years","3 years","4 years","5 years","5+ years","lead","manager","internship"]
    exp_score = 0
    for ek in experience_keywords:
        if ek in resume_text:
            exp_score += 5  # each match adds 5 points
    score += exp_score

    # 2. Education Keywords
    education_keywords = ["b.tech","m.tech","mba","phd","b.sc","bca"]
    edu_score = 0
    for ed in education_keywords:
        if ed in resume_text:
            edu_score += 5  # each match adds 5 points
    score += edu_score

    # 3. Resume Length Score (normalized)
    words = len(resume_text.split())
    if words >= 1000:
        length_score = 15
    elif words >= 500:
        length_score = 10
    elif words >= 200:
        length_score = 5
    else:
        length_score = 0
    score += length_score

    # Cap maximum score
    if score > 100:
        score = 100

    return score

if __name__ == "__main__":
    if len(sys.argv) < 3:
        print("0")
        sys.exit()

    file_path = sys.argv[1]
    keywords_input = sys.argv[2]

    resume_text = extract_text(file_path)
    score = generate_score(resume_text, keywords_input)

    print(score)
