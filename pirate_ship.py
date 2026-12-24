from fractions import Fraction


def fmt(x):
    if x.denominator == 1:
        return str(x.numerator)
    return f'{float(x):.2f}'


n, m = map(int, input().split())
items = []
for _ in range(m):
    name, weight, cost = input().split()
    items.append((name, int(weight), int(cost)))

# жадный выбор по убыванию стоимости единицы веса
items.sort(key=lambda it: Fraction(it[2], it[1]), reverse=True)

capacity = Fraction(n)
loaded = []
for name, weight, cost in items:
    if capacity <= 0:
        break
    take = min(capacity, Fraction(weight))
    loaded.append((name, take, take * Fraction(cost, weight)))
    capacity -= take

loaded.sort(key=lambda it: it[2], reverse=True)
for name, w, c in loaded:
    print(name, fmt(w), fmt(c))
