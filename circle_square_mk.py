import math
import random


def circle_square_mk(r, n):
    if n <= 0:
        raise ValueError('n должно быть положительным')
    hits = 0
    for _ in range(n):
        x = random.uniform(-r, r)
        y = random.uniform(-r, r)
        if x * x + y * y <= r * r:
            hits += 1
    return 4 * r * r * hits / n


if __name__ == '__main__':
    r = 1
    exact = math.pi * r ** 2
    for n in (10, 100, 1000, 10000, 100000, 1000000):
        errs = [abs(circle_square_mk(r, n) - exact) / exact for _ in range(20)]
        print(f'n={n:>8}: средняя относительная погрешность {sum(errs) / len(errs):.4%}')

