def compute_average_scores(scores):
    """scores -- список кортежей (по предметам); возвращает средние по студентам."""
    return tuple(sum(marks) / len(marks) for marks in zip(*scores))


if __name__ == '__main__':
    n, x = map(int, input().split())
    scores = [tuple(map(float, input().split())) for _ in range(x)]
    for avg in compute_average_scores(scores):
        print(f'{avg:.1f}')
