import os
import sys


def sort_files(path):
    """Имена файлов каталога: по расширению, внутри группы -- лексикографически."""
    files = [f for f in os.listdir(path) if os.path.isfile(os.path.join(path, f))]
    return sorted(files, key=lambda f: (os.path.splitext(f)[1], f))


if __name__ == '__main__':
    for name in sort_files(sys.argv[1]):
        print(name)
