n = int(input())
students = []
for _ in range(n):
    name = input().strip()
    score = float(input())
    students.append([name, score])

# вторая по величине (в порядке возрастания) оценка -- как в примере из условия
second = sorted({score for _, score in students})[1]
for name in sorted(name for name, score in students if score == second):
    print(name)
