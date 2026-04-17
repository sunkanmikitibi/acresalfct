import zipfile
import re
import sys

def extract_text_from_pptx(file_path):
    try:
        text_runs = []
        with zipfile.ZipFile(file_path, 'r') as slide_zip:
            for file in slide_zip.namelist():
                if file.startswith('ppt/slides/slide') and file.endswith('.xml'):
                    content = slide_zip.read(file).decode('utf-8')
                    # Find all text content in <a:t>...</a:t>
                    texts = re.findall(r'<a:t>(.*?)</a:t>', content)
                    if texts:
                        text_runs.append((file, texts))
        
        # Sort slides by slide number
        text_runs.sort(key=lambda x: int(re.search(r'slide(\d+)\.xml', x[0]).group(1)))
        
        for file, texts in text_runs:
            print(f"--- {file} ---")
            for text in texts:
                print(text)
    except Exception as e:
        print(f"Error: {e}")

if __name__ == '__main__':
    extract_text_from_pptx(sys.argv[1])
