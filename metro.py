n = int(input())
intervals = [tuple(map(int, input().split())) for _ in range(n)]
t = int(input())
print(sum(1 for a, b in intervals if a <= t <= b))
