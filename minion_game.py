s = input().strip()
vowels = set('AEIOU')
n = len(s)
kevin = 0
stuart = 0
# слово, начинающееся в позиции i, можно закончить в любой из n - i позиций
for i, ch in enumerate(s):
    if ch in vowels:
        kevin += n - i
    else:
        stuart += n - i

if kevin > stuart:
    print('Кевин', kevin)
elif stuart > kevin:
    print('Стюарт', stuart)
else:
    print('Ничья', kevin)
