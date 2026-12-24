import re

with open('example.txt', encoding='utf-8') as f:
    text = f.read()

# слово -- последовательность букв/цифр (знаки препинания и кавычки отбрасываются)
words = re.findall(r'\w+', text)
max_len = max(len(w) for w in words)
seen = []
for w in words:
    if len(w) == max_len and w not in seen:
        seen.append(w)
for w in seen:
    print(w)
