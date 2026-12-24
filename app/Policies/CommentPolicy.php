<?php

namespace App\Policies;

use App\Models\Article;
use App\Models\Comment;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class CommentPolicy
{
    public function viewAny(User $user, Article $article): Response
    {
        return $user->isReader()
            ? Response::allow()
            : Response::deny('Для просмотра комментариев требуется роль читателя.');
    }

    public function view(User $user, Comment $comment): Response
    {
        return $user->isReader()
            ? Response::allow()
            : Response::deny('Для просмотра комментария требуется роль читателя.');
    }

    public function create(User $user, Article $article): Response
    {
        return $user->isReader()
            ? Response::allow()
            : Response::deny('Добавлять комментарии может только читатель.');
    }

    public function update(User $user, Comment $comment): Response
    {
        return Response::deny('Изменять комментарии может только модератор.');
    }

    public function delete(User $user, Comment $comment): Response
    {
        return Response::deny('Удалять комментарии может только модератор.');
    }
}
