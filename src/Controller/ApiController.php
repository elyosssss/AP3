<?php

namespace App\Controller;

use App\Entity\User;

use App\Repository\UserRepository;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\JsonResponse;


use App\Utils\Utils;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;


final class ApiController extends AbstractController
{
    #[Route('/api', name: 'app_api')]
    public function index(): Response
    {
        return $this->render('api/index.html.twig', [
            'controller_name' => 'ApiController',
        ]);
    }
    
#[Route('/api/mobile/GetFindUser', name: 'app_api_mobile_getuser')]
public function GetFindUser(Request $request, UserRepository $userRepository, UserPasswordHasherInterface $userPasswordHasher,)
{
$postdata = json_decode($request->getContent());
if (isset($postdata->Email) && isset($postdata->Password)) {
$email = $postdata->Email;
$password = $postdata->Password;
} else 
return  Utils::ErrorMissingArgumentsDebug($request->getContent());
$user = $userRepository->findOneBy( ['email' => $email]);
if (!$user || !$userPasswordHasher->isPasswordValid($user, $password)) {
return Utils::ErrorInvalidCredentials();
}
$response = new Utils;
$tab = [];
return $response->GetJsonResponse($request, $user,$tab);
}
}
