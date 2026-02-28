<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class MovieController extends AbstractController
{
    #[Route('/movies', name: 'app_movies_index')]
    public function index(): Response
    {
        // Создаём массив фильмов
        $movies = [
            ['id' => 1, 'title' => 'Inception', 'year' => 2010],
            ['id' => 2, 'title' => 'The Matrix', 'year' => 1999],
            ['id' => 3, 'title' => 'Interstellar', 'year' => 2014],
            ['id' => 4, 'title' => 'The Dark Knight', 'year' => 2008],
            ['id' => 5, 'title' => 'Pulp Fiction', 'year' => 1994],
        ];

        return $this->render('movie/index.html.twig', [
            'movies' => $movies,
        ]);
    }

    #[Route('/movies/{id}', name: 'app_movies_show', requirements: ['id' => '\d+'])]
    public function show(int $id): Response
    {
        // Создаём массив фильмов (в реальном проекте это было бы из базы данных)
        $movies = [
            1 => ['id' => 1, 'title' => 'Inception', 'year' => 2010, 'description' => 'Вор, который крадёт корпоративные секреты через использование технологии совместного использования снов, получает обратный заказ: внедрить идею в разум генерального директора.'],
            2 => ['id' => 2, 'title' => 'The Matrix', 'year' => 1999, 'description' => 'Компьютерный хакер узнаёт от таинственных повстанцев о истинной природе своей реальности и своей роли в войне против её контролёров.'],
            3 => ['id' => 3, 'title' => 'Interstellar', 'year' => 2014, 'description' => 'Команда исследователей путешествует через червоточину в космосе в попытке обеспечить выживание человечества.'],
            4 => ['id' => 4, 'title' => 'The Dark Knight', 'year' => 2008, 'description' => 'Когда угроза, известная как Джокер, погружает Готэм в анархию, Бэтмен должен принять одну из самых больших психологических и физических проверок своей способности сражаться с несправедливостью.'],
            5 => ['id' => 5, 'title' => 'Pulp Fiction', 'year' => 1994, 'description' => 'Жизни двух наёмных убийц, боксёра, гангстера и его жены переплетаются в четырёх историях насилия и искупления.'],
        ];

        // Проверяем, существует ли фильм
        if (!isset($movies[$id])) {
            throw $this->createNotFoundException('Фильм не найден');
        }

        $movie = $movies[$id];

        return $this->render('movie/show.html.twig', [
            'movie' => $movie,
        ]);
    }

    #[Route('/movies/random', name: 'app_movies_random')]
    public function random(): Response
    {
        // Создаём массив фильмов
        $movies = [
            1 => ['id' => 1, 'title' => 'Inception', 'year' => 2010, 'description' => 'Вор, который крадёт корпоративные секреты через использование технологии совместного использования снов, получает обратный заказ: внедрить идею в разум генерального директора.'],
            2 => ['id' => 2, 'title' => 'The Matrix', 'year' => 1999, 'description' => 'Компьютерный хакер узнаёт от таинственных повстанцев о истинной природе своей реальности и своей роли в войне против её контролёров.'],
            3 => ['id' => 3, 'title' => 'Interstellar', 'year' => 2014, 'description' => 'Команда исследователей путешествует через червоточину в космосе в попытке обеспечить выживание человечества.'],
            4 => ['id' => 4, 'title' => 'The Dark Knight', 'year' => 2008, 'description' => 'Когда угроза, известная как Джокер, погружает Готэм в анархию, Бэтмен должен принять одну из самых больших психологических и физических проверок своей способности сражаться с несправедливостью.'],
            5 => ['id' => 5, 'title' => 'Pulp Fiction', 'year' => 1994, 'description' => 'Жизни двух наёмных убийц, боксёра, гангстера и его жены переплетаются в четырёх историях насилия и искупления.'],
        ];

        // Выбираем случайный фильм
        $randomKey = array_rand($movies);
        $randomMovie = $movies[$randomKey];

        return $this->render('movie/random.html.twig', [
            'movie' => $randomMovie,
        ]);
    }
}