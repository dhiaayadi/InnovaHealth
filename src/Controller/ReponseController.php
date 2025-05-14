<?php

namespace App\Controller;

use App\Entity\Reclamation;
use App\Entity\Reponse;
use App\Form\ReponseType;
use App\Repository\ReponseRepository;
use DateTime;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Knp\Component\Pager\PaginatorInterface;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;

class ReponseController extends AbstractController
{
    #[Route('/reponse', name: 'app_reponse')]
    public function index(): Response
    {
        return $this->render('base1.html.twig', [
            'controller_name' => 'ReponseController',
        ]);
    }
    #[Route('/add_Reponse/{id}', name: 'add_Reponse')]

    public function Add(Request  $request ,Reclamation $reclamation, EntityManagerInterface $em  , MailerInterface $mailer) : Response {
        $Reponse =  new Reponse() ;
        $form =  $this->createForm(ReponseType::class,$Reponse) ;
         $form->handleRequest($request) ;
        if($form->isSubmitted()&& $form->isValid()){
            $Reponse->setDate(new DateTime('now'));
            $reclamation->setDateResolution(new DateTime(('now')));
            $Reponse->setReclamations($reclamation);
            $em->persist($Reponse);
            $em->flush();
          
          
            $email = (new Email())
            ->from('Admin@gmail.com')
           ->to('User@gmail.com')
           ->subject('Votre Réclamation est bien traité   ')
           ->text('Bonjour, votre réclamation a été triaté avec succées.');
       
       $mailer->send($email);
       




            return $this ->redirectToRoute('afficher_reclamation') ;
        }
        return $this->render('reponse/frontadd.html.twig' , [
            'form' => $form->createView()
        ]) ;
    }


    #[Route('/edit/{id}', name: 'edit_Reponse')]

    public function edit(Request  $request ,Reponse $Reponse, EntityManagerInterface $em ) : Response {
         $form =  $this->createForm(ReponseType::class,$Reponse) ;
         $form->handleRequest($request) ;
        if($form->isSubmitted()&& $form->isValid()){
            $Reponse->setDate(new DateTime('now'));
          //  $reclamation->setDateResolution(new DateTime(('now')));
          //  $Reponse->setReclamations($reclamation);
            $em->persist($Reponse);
            $em->flush();
            return $this ->redirectToRoute('afficher_reclamation') ;
        }
        return $this->render('reponse/frontadd.html.twig' , [
            'form' => $form->createView()
        ]) ;
    }



    #[Route('/afficher_reponse', name: 'afficher_reponse')]
    public function AfficheReponse (ReponseRepository $repo ,PaginatorInterface $paginator ,Request $request     ): Response
    {
        //$repo=$this ->getDoctrine()->getRepository(Reponse::class) ;
        $Reponse=$repo->findAll() ;
        $pagination = $paginator->paginate(
            $Reponse,
            $request->query->getInt('page', 1),
            3 // items per page
        );
        return $this->render('reponse/index.html.twig' , [
            'Reponse' => $pagination ,
            'ajoutA' => $Reponse
        ]) ;
    }
    #[Route('/afficher_reponseAdmin', name: 'afficher_reponseAdmin')]
    public function AfficheReponseAdmin (ReponseRepository $repo ,PaginatorInterface $paginator ,Request $request     ): Response
    {
        //$repo=$this ->getDoctrine()->getRepository(Reponse::class) ;
        $Reponse=$repo->findAll() ;
        $pagination = $paginator->paginate(
            $Reponse,
            $request->query->getInt('page', 1),
            3 // items per page
        );
        return $this->render('reponse/indexAdmin.html.twig' , [
            'Reponse' => $pagination ,
            'ajoutA' => $Reponse
        ]) ;
    }

    #[Route('/delete_adh/{id}', name: 'delete_adh')]
    public function Delete($id,ReponseRepository $repository , ManagerRegistry $doctrine) : Response {
        $Reponse=$repository->find($id) ;
        $em=$doctrine->getManager() ;
        $Reponse->getReclamations()->setDateResolution(null);
        $em->remove($Reponse);
        $em->flush();
        return $this->redirectToRoute("afficher_reponseAdmin") ;

    }
    #[Route('/update_adh/{id}', name: 'update_adh')]
    function update(ReponseRepository $repo,$id,Request $request , ManagerRegistry $doctrine){
        $Reponse = $repo->find($id) ;
        $form=$this->createForm(ReponseType::class,$Reponse) ;
        $form->add('update' , SubmitType::class) ;
        $form->handleRequest($request) ;
        if($form->isSubmitted()&& $form->isValid()){

            $Reponse = $form->getData();
            $em=$doctrine->getManager() ;
            $em->flush();
            return $this ->redirectToRoute('afficher_reclamation') ;
        }
        return $this->render('reponse/update.html.twig' , [
            'form' => $form->createView()
        ]) ;

    }
   
}
