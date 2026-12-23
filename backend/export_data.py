import sqlite3
import json
import os
import sys

sys.stdout.reconfigure(encoding='utf-8')

db_path = os.path.abspath(os.path.join(os.path.dirname(__file__), "../original_project/database/database.sqlite"))
print("Reading SQLite database:", db_path)

conn = sqlite3.connect(db_path)
conn.row_factory = sqlite3.Row
cur = conn.cursor()

def fetch_table(table_name):
    cur.execute(f"SELECT * FROM {table_name}")
    rows = cur.fetchall()
    result = []
    for r in rows:
        d = dict(r)
        # Parse JSON fields if present
        for k, v in d.items():
            if isinstance(v, str) and (v.startswith('{') and v.endswith('}') or v.startswith('[') and v.endswith(']')):
                try:
                    d[k] = json.loads(v)
                except Exception:
                    pass
        result.append(d)
    return result

data = {
    "products": fetch_table("products"),
    "categories": fetch_table("categories"),
    "brands": fetch_table("brands"),
    "banners": fetch_table("banners"),
    "orders": fetch_table("orders"),
    "order_items": fetch_table("order_items"),
    "inspections": fetch_table("inspections"),
    "articles": fetch_table("articles"),
    "users": fetch_table("users"),
}

output_path = os.path.abspath(os.path.join(os.path.dirname(__file__), "data.json"))
with open(output_path, "w", encoding="utf-8") as f:
    json.dump(data, f, ensure_ascii=False, indent=2)

print(f"Exported successfully to {output_path}")
for k, v in data.items():
    print(f" - {k}: {len(v)} records")
