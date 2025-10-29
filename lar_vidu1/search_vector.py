import os
import faiss
import numpy as np
import mysql.connector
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
    port=3307,  # 👈 sửa theo cổng MySQL của bạn
    user="root",
    password="",   # để trống vì XAMPP root không có mật khẩu
    database="ecommerce2024"
)
cursor = conn.cursor(dictionary=True)

# Load FAISS index
index = faiss.read_index("products.index")

# --- Nhập câu hỏi từ người dùng ---
query = input("Nhập mô tả sản phẩm bạn cần tìm: ")

# Tạo embedding cho query
resp = client.embeddings.create(
    model="text-embedding-3-small",
    input=query
)
query_vec = np.array(resp.data[0].embedding).astype("float32").reshape(1, -1)

# Tìm top 5 sản phẩm gần nhất
k = 5
distances, indices = index.search(query_vec, k)

# Lấy ID sản phẩm từ DB
cursor.execute("SELECT id, name, description, price FROM products")
all_products = cursor.fetchall()

print("\n🔎 Kết quả gợi ý:")
for idx, dist in zip(indices[0], distances[0]):
    if idx < len(all_products):
        p = all_products[idx]
        print(f"- {p['name']} | Giá: {p['price']} | {p['description']} (độ gần: {dist:.4f})")
