import sys

from my_sum import my_sum


def parse(s):
    try:
        return int(s)
    except ValueError:
        return float(s)


if __name__ == '__main__':
    print(my_sum(*(parse(a) for a in sys.argv[1:])))
