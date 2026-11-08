<?php
declare(strict_types=1);
namespace AVClassQuiz;
use AVClass\Core\Router; use AVClass\Core\View; use AVClass\Core\Database;
final class Plugin {
    public function __construct(private Router $router, private View $view, private Database $db) {}
    public function register(): void {
        $this->view->environment()->getLoader()->addPath(dirname(__DIR__).'/templates','Quiz');
        $this->router->get('/plugins/quiz', function(){ if(empty($_SESSION['user'])){header('Location: /login');return;} $rows=$this->db->pdo()->query('SELECT id,title,status FROM quiz_exams ORDER BY id DESC')->fetchAll(); $this->view->render('@Quiz/index.html.twig',['exams'=>$rows,'user'=>$_SESSION['user']]); });
    }
}
