import os
import sys


def find_file(filename, root):
    """Рекурсивный поиск файла относительно root. Возвращает путь или None."""
    for dirpath, dirnames, filenames in os.walk(root):
        dirnames.sort()
        if filename in filenames:
            return os.path.join(dirpath, filename)
    return None


def first_lines(path, count=5):
    with open(path, encoding='utf-8', errors='replace') as f:
        return [line.rstrip('\n') for _, line in zip(range(count), f)]


if __name__ == '__main__':
    name = sys.argv[1]
    root = os.path.dirname(os.path.abspath(__file__))
    found = find_file(name, root)
    if found is None:
        print(f'Файл {name} не найден')
    else:
        for line in first_lines(found):
            print(line)
