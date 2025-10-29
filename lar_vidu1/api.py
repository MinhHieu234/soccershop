from fastapi import FastAPI, Request
from fastapi.middleware.cors import CORSMiddleware
import faiss, numpy as np
import mysql.connector
from openai import OpenAI
import os, re
from dotenv import load_dotenv

# ===============================
# ⚙️ Cấu hình cơ bản
# ===============================
load_dotenv()
app = FastAPI()

app.add_middleware(
    CORSMiddleware,
    allow_origins=["http://127.0.0.1:8000"],  # Laravel frontend
    allow_credentials=True,
    allow_methods=["*"],
    allow_headers=["*"],
)

# ===============================
# 🔑 Kết nối OpenAI + FAISS + MySQL
# ===============================
client = OpenAI(api_key=os.getenv("OPENAI_API_KEY"))

BASE_DIR = os.path.dirname(os.path.abspath(__file__))
index_path = os.path.join(BASE_DIR, "products.index")
index = faiss.read_index(index_path)

conn = mysql.connector.connect(
    host="localhost",
    user="root",
    password="",
    port=3307,
    database="ecommerce2024"
)
cursor = conn.cursor(dictionary=True)

# ===============================
# 💬 API Chatbot
# ===============================
@app.post("/chatbot")
async def chatbot(req: Request):
    try:
        data = await req.json()
        question = data.get("message", "").strip()

        if not question:
            return {"reply": "⚠️ Bạn chưa nhập câu hỏi."}

        # 🧠 Tạo embedding câu hỏi
        resp = client.embeddings.create(
            model="text-embedding-3-small",
            input=question
        )
        q_emb = np.array(resp.data[0].embedding).astype("float32").reshape(1, -1)

        # 🔍 Tìm top 3 sản phẩm gần nhất
        distances, indices = index.search(q_emb, 3)
        ids = [int(i) for i in indices[0] if i >= 0]

        if not ids:
            return {"reply": "❌ Không tìm thấy sản phẩm phù hợp."}

        q_lower = question.lower()

        # 🔎 Lọc theo thương hiệu nếu có trong câu hỏi
        keyword_filter = ""
        if "nike" in q_lower:
            keyword_filter = "AND LOWER(name) LIKE '%nike%'"
        elif "adidas" in q_lower:
            keyword_filter = "AND LOWER(name) LIKE '%adidas%'"
        elif "puma" in q_lower:
            keyword_filter = "AND LOWER(name) LIKE '%puma%'"
        elif "mizuno" in q_lower:
            keyword_filter = "AND LOWER(name) LIKE '%mizuno%'"

        cursor.execute(f"""
            SELECT id, name, price, image_path, quantity as stock 
            FROM products 
            WHERE id IN ({','.join(['%s'] * len(ids))})
            {keyword_filter}
        """, tuple(ids))
        products = cursor.fetchall()

        if not products:
            return {"reply": "❌ Không tìm thấy sản phẩm phù hợp."}

        # ==============================
        # 🟢 Nếu hỏi về size
        # ==============================
        if "size" in q_lower or "cỡ" in q_lower:
            size_match = re.search(r"size\s*(\d+)", q_lower)
            if size_match:
                size_num = int(size_match.group(1))
                matched = []

                for p in products:
                    cursor.execute("""
                        SELECT ps.quantity 
                        FROM product_size ps
                        JOIN sizes s ON ps.size_id = s.id
                        WHERE ps.product_id = %s 
                          AND s.name LIKE %s
                    """, (p["id"], f"%{size_num}%"))
                    size_info = cursor.fetchone()  # ⚠️ Bắt buộc phải có dòng này

                    if size_info and size_info["quantity"] > 0:
                        matched.append({
                            "name": p["name"],
                            "img": f"http://127.0.0.1:8000/storage/{p['image_path']}",
                            "price": f"{p['price']:,}đ",
                            "qty": size_info["quantity"],
                            "link": f"http://127.0.0.1:8000/products/{p['id']}"
                        })

                if matched:
                    html = """
                    <b>✅ Các sản phẩm có size bạn hỏi:</b>
                    <div style='display:flex;flex-wrap:wrap;gap:12px;
                                padding:10px;margin-top:8px;justify-content:center;'>
                    """
                    for m in matched:
                        html += f"""
                        <div style='width:140px;text-align:center;background:#fff;
                                    border:1px solid #ddd;border-radius:12px;padding:8px;
                                    box-shadow:0 2px 5px rgba(0,0,0,0.1);'>
                            <img src='{m['img']}' width='110' height='110'
                                 style='object-fit:cover;border-radius:8px;margin-bottom:6px;'/><br>
                            <div style='font-size:13px;font-weight:600;
                                        height:34px;overflow:hidden;text-overflow:ellipsis;'>
                                        {m['name']}</div>
                            <div style='color:#e60023;font-size:13px;margin:2px 0;'><b>{m['price']}</b></div>
                            👟 {m['qty']} đôi<br>
                            <a href='{m['link']}' target='_blank'
                               style='display:inline-block;margin-top:4px;padding:4px 10px;font-size:12px;
                                      background:#198754;color:white;border-radius:8px;
                                      text-decoration:none;'>Xem</a>
                        </div>
                        """
                    html += "</div>"
                    return {"reply": html}
                else:
                    return {"reply": f"❌ Không tìm thấy sản phẩm nào còn size {size_num}."}
            else:
                return {"reply": "🔎 Bạn muốn hỏi size bao nhiêu? (vd: size 39, size 42 ...)"}

        # ==============================
        # 🟢 Nếu hỏi giá
        # ==============================
        if any(kw in q_lower for kw in ["giá", "bao nhiêu", "tiền", "bn"]):
            html = """
            <b>💰 Các sản phẩm liên quan:</b>
            <div style='display:flex;flex-wrap:wrap;gap:12px;
                        padding:10px;margin-top:8px;justify-content:center;'>
            """
            for p in products:
                img = f"http://127.0.0.1:8000/storage/{p['image_path']}"
                link = f"http://127.0.0.1:8000/products/{p['id']}"
                price = f"{p['price']:,}đ"
                html += f"""
                <div style='width:140px;text-align:center;background:#fff;
                            border:1px solid #ddd;border-radius:12px;padding:8px;
                            box-shadow:0 2px 5px rgba(0,0,0,0.1);'>
                    <img src='{img}' width='110' height='110' 
                         style='object-fit:cover;border-radius:8px;margin-bottom:6px;'/><br>
                    <div style='font-size:13px;font-weight:600;height:34px;overflow:hidden;
                                text-overflow:ellipsis;'>{p['name']}</div>
                    <div style='color:#e60023;font-size:13px;margin:2px 0;'><b>{price}</b></div>
                    <a href='{link}' target='_blank'
                       style='display:inline-block;margin-top:4px;padding:4px 10px;font-size:12px;
                              background:#0d6efd;color:white;border-radius:8px;text-decoration:none;'>Xem</a>
                </div>
                """
            html += "</div>"
            return {"reply": html}

        # ==============================
        # 🟢 Nếu hỏi tồn kho
        # ==============================
        if any(kw in q_lower for kw in ["còn hàng", "tồn", "số lượng", "bao nhiêu cái"]):
            html = """
            <b>📦 Tồn kho sản phẩm:</b>
            <div style='display:flex;flex-wrap:wrap;gap:12px;
                        padding:10px;margin-top:8px;justify-content:center;'>
            """
            for p in products:
                img = f"http://127.0.0.1:8000/storage/{p['image_path']}"
                link = f"http://127.0.0.1:8000/products/{p['id']}"
                price = f"{p['price']:,}đ"
                stock = p['stock']
                status = "✅ Còn hàng" if stock > 0 else "❌ Hết hàng"
                html += f"""
                <div style='width:140px;text-align:center;background:#fff;
                            border:1px solid #ddd;border-radius:12px;padding:8px;
                            box-shadow:0 2px 5px rgba(0,0,0,0.1);'>
                    <img src='{img}' width='110' height='110' 
                         style='object-fit:cover;border-radius:8px;margin-bottom:6px;'/><br>
                    <div style='font-size:13px;font-weight:600;height:34px;overflow:hidden;
                                text-overflow:ellipsis;'>{p['name']}</div>
                    {status}<br>📦 {stock} sản phẩm<br>
                    💰 {price}<br>
                    <a href='{link}' target='_blank'
                       style='display:inline-block;margin-top:4px;padding:4px 10px;font-size:12px;
                              background:#198754;color:white;border-radius:8px;text-decoration:none;'>Xem</a>
                </div>
                """
            html += "</div>"
            return {"reply": html}

        # ==============================
        # 🟢 Mặc định: hiển thị gợi ý sản phẩm
        # ==============================
        html = """
        <b>👟 Có thể bạn muốn xem:</b>
        <div style='display:flex;flex-wrap:wrap;gap:12px;
                    padding:10px;margin-top:8px;justify-content:center;'>
        """
        for p in products:
            img = f"http://127.0.0.1:8000/storage/{p['image_path']}"
            link = f"http://127.0.0.1:8000/products/{p['id']}"
            price = f"{p['price']:,}đ"
            html += f"""
            <div style='width:140px;text-align:center;background:#fff;
                        border:1px solid #ddd;border-radius:12px;padding:8px;
                        box-shadow:0 2px 5px rgba(0,0,0,0.1);'>
                <img src='{img}' width='110' height='110' 
                     style='object-fit:cover;border-radius:8px;margin-bottom:6px;'/><br>
                <div style='font-size:13px;font-weight:600;height:34px;overflow:hidden;
                            text-overflow:ellipsis;'>{p['name']}</div>
                <div style='color:#e60023;font-size:13px;margin:2px 0;'><b>{price}</b></div>
                <a href='{link}' target='_blank'
                   style='display:inline-block;margin-top:4px;padding:4px 10px;font-size:12px;
                          background:#198754;color:white;border-radius:8px;text-decoration:none;'>Xem</a>
            </div>
            """
        html += "</div>"
        return {"reply": html}

    except Exception as e:
        return {"reply": f"❌ Lỗi server: {str(e)}"}
