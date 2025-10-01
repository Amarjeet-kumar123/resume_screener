import os
import docx2txt
import PyPDF2

def parse_resume(file_path):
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
                    text += page_text + "\n"
    else:
        text = "Unsupported file format!"

    return text

if __name__ == "__main__":
    # Update your file path here
    file_path = r"C:\Users\9262a\OneDrive\Documents\cv.pdf"  # raw string for Windows path

    resume_text = parse_resume(file_path)
    print("----- Resume Text Start -----\n")
    print(resume_text)
    print("\n----- Resume Text End -----")

