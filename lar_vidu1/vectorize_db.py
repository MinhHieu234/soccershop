import os
import mysql.connector
import faiss
import numpy as np
from openai import OpenAI
from dotenv import load_dotenv

# Load biến môi trường
load_dotenv()
api_key = os.getenv("OPENAI_API_KEY")

# Kết nối OpenAI
client = OpenAI(api_key=api_key)

# Kết nối MySQL
conn = mysql.connector.connect(
    host="localhost",
    user="root",
    port=3307,     # 👈 đúng port của bạn
    password="",   # nếu có mật khẩu thì điền
    database="ecommerce2024"
)
cursor = conn.cursor()
cursor.execute("SELECT id, name, description FROM products")
rows = cursor.fetchall()

texts = [f"{r[1]} - {r[2]}" for r in rows]
embeddings = []
ids = []

for r in rows:
    text = f"{r[1]} - {r[2]}"
    resp = client.embeddings.create(
        model="text-embedding-3-small",
        input=text
    )
    embeddings.append(resp.data[0].embedding)
    ids.append(r[0])

dim = len(embeddings[0])
index = faiss.IndexFlatL2(dim)
index.add(np.array(embeddings).astype("float32"))

# ✅ Lưu file index trong cùng folder
BASE_DIR = os.path.dirname(os.path.abspath(__file__))
index_path = os.path.join(BASE_DIR, "products.index")
faiss.write_index(index, index_path)

print(f"✅ Đã lưu dữ liệu thành vector DB ({index_path})")
