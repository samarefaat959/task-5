# Sample Superstore — Data Analysis Report

## 1. Introduction
This project analyzes the Sample Superstore dataset to understand sales and profitability across time, product categories, customer segments and geographic regions.

## 2. Dataset overview
- Records: 9,994
- Columns: 21
- Date range: 2014–2017
- Distinct orders: 5,009
- Unique customers: 793
- Missing values in the supplied file: 0

The dataset includes order and shipping dates, customer and geographic details, product categories, sales, quantity, discount and profit.

## 3. Key performance indicators
| KPI | Result |
|---|---:|
| Total Sales | $2,297,200.86 |
| Total Profit | $286,397.02 |
| Profit Margin | 12.47% |
| Orders | 5,009 |
| Customers | 793 |
| Loss-making Orders | 1,022 |

Profit margin is calculated as total profit divided by total sales.

## 4. Analysis and findings

### Sales over time
Annual sales increased from $484,247.50 in 2014 to $733,215.26 in 2017. The highest annual sales occurred in 2017. November 2017 was the strongest individual month by sales, at $118,447.83.

### Product categories
Technology generated the highest category sales ($836,154.03) and profit ($145,454.95). Furniture generated $741,999.80 in sales but only $18,451.27 in profit, giving it a much lower margin than the other categories.

### Sub-categories
Tables recorded the largest total loss (-$17,725.48). Bookcases (-$3,472.56) and Supplies (-$1,189.10) also had negative total profit. These results suggest that those sub-categories deserve closer review.

### Regions
West recorded the highest sales ($725,457.82) and profit ($108,418.45). East was the second-highest region by sales.

### Customer segments
Consumer generated the highest sales ($1,161,401.35), followed by Corporate ($706,146.37) and Home Office ($429,653.15).

### Order profitability
There were 1,022 orders with negative total profit out of 5,009 distinct orders.

## 5. Conclusion
The dataset shows an increase in annual sales over the period, with Technology and the West region leading in sales and profit. Tables is the clearest sub-category loss area in these results. A practical next step would be to review discounts, pricing and costs for loss-making products and orders before making business decisions.

## 6. Method
All figures above were calculated from the 9,994 rows in the supplied CSV. Sales and profit were grouped by the relevant dimensions. The profit margin was calculated as total profit divided by total sales. Loss-making orders were counted after aggregating profit at the Order ID level.

## 7. Source
Sample - Superstore.csv — Kaggle dataset downloaded and supplied for this project.