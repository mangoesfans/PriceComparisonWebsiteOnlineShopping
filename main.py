import sys
from scraper.lelong_scraper import scrape_lelong
from scraper.allit_scraper import scrape_allit
from scraper.youbeli_scraper import scrape_youbeli
from scraper.tmt_scraper import scrape_tmt
from scraper.gloo_scraper import scrape_gloo
import re

if __name__ == "__main__":
    # Get arguments from command line
    SEARCH_KEYWORD = sys.argv[1] if len(sys.argv) > 1 else "laptop"
    MIN_PRICE = float(sys.argv[2]) if len(sys.argv) > 2 else 1000
    MAX_PRICE = float(sys.argv[3]) if len(sys.argv) > 3 else 10000
    SORT_ORDER = sys.argv[4] if len(sys.argv) > 4 else "asc"
    
    # Rest of your existing code...

# -------------------------------
# 🛠️ CONFIGURATION
# -------------------------------
# SEARCH_KEYWORD = "laptop"
# MIN_PRICE = 1000
# MAX_PRICE = 10000
# KEYWORDS_REQUIRED = ["HP", "laptop"]   # All these words must appear in product name
# SORT_ORDER = "asc"  # "asc" = Low to High, "desc" = High to Low

# -------------------------------
# 📦 Collect All Results
# -------------------------------
print("\n================= Product Comparison Results =================\n")

results = []

print("🔍 Searching on Lelong...")
results += scrape_lelong(SEARCH_KEYWORD)

print("🔍 Searching on All IT Hypermarket...")
results += scrape_allit(SEARCH_KEYWORD)

print("🔍 Searching on Youbeli...")
results += scrape_youbeli(SEARCH_KEYWORD)

print("🔍 Searching on TMT Online...")
results += scrape_tmt(SEARCH_KEYWORD)

print("🔍 Searching on GLOO...")
results += scrape_gloo(SEARCH_KEYWORD)

# -------------------------------
# 🔍 Helper: Clean & Convert Price
# -------------------------------
def extract_price(price_str):
    clean_str = re.sub(r"[^\d.]", "", price_str.replace(",", ""))
    try:
        return float(clean_str)
    except:
        return None

# -------------------------------
# 🧹 Step 1: Filter Results
# -------------------------------
filtered_results = []
for item in results:
    name = item["name"]
    price_str = item["price"]
    price = extract_price(price_str)

    if price is None:
        continue

    # Filter by price range
    if not (MIN_PRICE <= price <= MAX_PRICE):
        continue

    # Filter by keyword match
    name_lower = name.lower()
    if not all(k.lower() in name_lower for k in KEYWORDS_REQUIRED):
        continue

    item["price_value"] = price  # Add extracted price for sorting
    filtered_results.append(item)

# -------------------------------
# 🔃 Step 2: Sort Results by Price
# -------------------------------
reverse_sort = SORT_ORDER == "desc"
filtered_results.sort(key=lambda x: x["price_value"], reverse=reverse_sort)

# -------------------------------
# 📄 Step 3: Display & Save
# -------------------------------
print("\n✅ Filtered & Sorted Results:\n")

with open("results.txt", "w", encoding="utf-8") as file:
    for item in filtered_results:
        line = f"Name: {item['name']}\nLink: {item['link']}\nPrice: {item['price']}\n{'-'*40}\n"
        print(line)
        file.write(line)

print("✅ Scraping complete. Filtered results saved to results.txt")
