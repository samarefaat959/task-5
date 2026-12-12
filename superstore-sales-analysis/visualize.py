from pathlib import Path
import pandas as pd
import matplotlib.pyplot as plt

ROOT = Path(__file__).parent
DATA = ROOT / "data"
CHARTS = ROOT / "charts"
CHARTS.mkdir(exist_ok=True)

def bar_chart(labels, values, title, ylabel, filename):
    plt.figure(figsize=(9, 5))
    plt.bar(labels, values)
    plt.title(title)
    plt.ylabel(ylabel)
    plt.xticks(rotation=30, ha="right")
    plt.tight_layout()
    plt.savefig(CHARTS / filename, dpi=180)
    plt.close()

category = pd.read_csv(DATA / "category_performance.csv")
region = pd.read_csv(DATA / "region_performance.csv")
sub = pd.read_csv(DATA / "subcategory_performance.csv")
monthly = pd.read_csv(DATA / "monthly_trend.csv")

bar_chart(category["Category"], category["Sales"],
          "Sales by Category", "Sales (USD)", "sales_by_category.png")
bar_chart(category["Category"], category["Profit"],
          "Profit by Category", "Profit (USD)", "profit_by_category.png")
bar_chart(region["Region"], region["Sales"],
          "Sales by Region", "Sales (USD)", "sales_by_region.png")
bar_chart(sub["Sub-Category"], sub["Profit"],
          "Profit by Sub-Category", "Profit (USD)", "profit_by_subcategory.png")

plt.figure(figsize=(10, 5))
plt.plot(monthly["Month"], monthly["Sales"], marker="o", markersize=3)
plt.title("Monthly Sales Trend")
plt.ylabel("Sales (USD)")
plt.xticks(rotation=45, ha="right")
plt.tight_layout()
plt.savefig(CHARTS / "monthly_sales_trend.png", dpi=180)
plt.close()

print("Charts regenerated in the charts folder.")
