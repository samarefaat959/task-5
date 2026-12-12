# Sample Superstore — Sales Analysis

A descriptive analysis of the Sample Superstore retail dataset. The calculations and findings in this project were produced from the complete CSV supplied for the assignment (9,994 rows and 21 columns, 2014–2017).

## Project contents
- `Superstore_Interactive_Dashboard.html` — interactive charts for sales, profit, region, category, sub-category and customer segment.
- `report/Analysis_Report.md` — written analysis and conclusion.
- `data/` — aggregated data tables used by the dashboard.
- `visualize.py` — script to regenerate the static charts from the CSV summary files.
- `GITHUB_COMMANDS.md` — Git commands based on the course lecture.

## Main results
- Total sales: **$2,297,200.86**
- Total profit: **$286,397.02**
- Profit margin: **12.47%**
- Orders: **5,009**
- Unique customers: **793**
- Loss-making orders: **1,022**
- Technology leads category sales and profit.
- West leads regional sales and profit.
- Tables has the largest sub-category loss (**-$17,725.48**).

## Dataset
Sample - Superstore.csv, obtained from Kaggle. The project analysis is calculated from the complete source CSV. The full row-level file is not committed here; aggregated tables are included for reproducibility of the visualizations.

## How to view
Open `Superstore_Interactive_Dashboard.html` in a browser with an internet connection (the charts load Chart.js from a CDN).

## Note
These are descriptive results. They show patterns in the dataset and do not prove why the patterns occurred.