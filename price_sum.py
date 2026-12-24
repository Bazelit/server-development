import csv

totals = [0.0, 0.0, 0.0]
with open('products.csv', encoding='utf-8', newline='') as f:
    reader = csv.reader(f)
    next(reader)  # заголовок
    for row in reader:
        if not row:
            continue
        for i in range(3):
            totals[i] += float(row[i + 1])

print(*(f'{t:.2f}' for t in totals))
