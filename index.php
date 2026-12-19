<?php

session_start(); // inicia sessão para armazenar informações do usuário

$envFile = __DIR__ . '/.env';
if (file_exists($envFile)) {
    foreach (file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        if (str_starts_with(trim($line), '#') || !str_contains($line, '=')) continue;
        [$key, $value] = explode('=', $line, 2);
        $_ENV[trim($key)] = trim($value);
    }
}

require_once 'autoload.php'; // irá incluir os conteúdos de autoload

$route = $_SERVER['REQUEST_URI']; // array que armazena informações do server e das requisições do usuário
$route = explode('?', $route)[0]; // explode a string em um array, separando pelo caractere '?' e pegando o primeiro elemento do array

switch($route) {
    case '/':
        $auth = new AuthController();
        if($auth->checkAuth()) {
            $controller = new ViewController();
            $controller->render('home');
        } else {
            header('Location: /login');
        }
        break;

    case '/login':
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $request = file_get_contents("php://input");//pega tudo que está sendo enviado no corpo http
            $data_obj = json_decode($request);
            
            $auth = new AuthController();
            $result = $auth->login($data_obj->username, $data_obj->password);

            if ($result) {
                header('Content-Type: application/json');
                echo json_encode(['success' => true, 'message' => 'Login successful']);
            } else {
                header('Content-Type: application/json');
                echo json_encode(['success' => false, 'message' => 'Login failed']);
            }

        } else {
            $controller = new ViewController();
            $controller->render('login');
        }
        break;
    case '/register':
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $request = file_get_contents("php://input");
            $data_obj = json_decode($request);

            $auth = new AuthController();
            $result = $auth->register($data_obj->username, $data_obj->password);

            if($result) {
                header('Content-Type: application/json');
                echo json_encode(['success' => true, 'message' => 'Registration successful']);
            } else {
                header('Content-Type: application/json');
                echo json_encode(['success' => false, 'message' => 'Registration failed']);
            }
        }else{
            $controller = new ViewController();
            $controller->render('register');
        }
        break;
    case '/change-password':
        $auth = new AuthController();
        if (!$auth->checkAuth()) {
            header('Location: /login');
            break;
        }

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            // VULNERÁVEL (proposital): sem token CSRF e sem checar Origin ou Content-Type
            $data_obj = json_decode(file_get_contents("php://input"));
            $result = $auth->changePassword($data_obj->username ?? '', $data_obj->password ?? '');

            if ($result) {
                $_SESSION['flag'] = 'FLAG{YOU_HACKED_THIS!NOW_YOU_CAN_ENTER_WITH_YOUR_PASSWORD}';
            }

            header('Content-Type: application/json');
            echo json_encode([
                'success' => $result,
                'message' => $result ? 'Password updated' : 'Update failed'
            ]);
        } else {
            $controller = new ViewController();
            $controller->render('change-password');
        }
        break;
    default:
        echo "Page Not Found";
        break;
}