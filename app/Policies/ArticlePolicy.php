<?php

namespace App\Policies;

use App\Models\Article;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class ArticlePolicy
{
    public function viewAny(User $user): Response
    {
        return $user->isReader()
            ? Response::allow()
            : Response::deny('Для просмотра новостей требуется роль читателя.');
    }

    public function view(User $user, Article $article): Response
    {
        return $user->isReader()
            ? Response::allow()
            : Response::deny('Для просмотра новости требуется роль читателя.');
    }

    public function create(User $user): Response
    {
        return Response::deny('Создавать новости может только модератор.');
    }

    public function update(User $user, Article $article): Response
    {
        return Response::deny('Изменять новости может только модератор.');
    }

    public function delete(User $user, Article $article): Response
    {
        return Response::deny('Удалять новости может только модератор.');
    }
}
