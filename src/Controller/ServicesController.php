<?php

namespace App\Controller;

use Symfony\Component\Validator\Validator\ValidatorInterface;
use App\Entity\Services;
use App\Form\ServicesType;
use App\Repository\ServicesRepository;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Knp\Component\Pager\PaginatorInterface;
use Symfony\Component\Filesystem\Filesystem;
use Symfony\Component\HttpKernel\KernelInterface;

class ServicesController extends AbstractController
{
    private $filesystem;
    private $uploadsDir;

    public function __construct(Filesystem $filesystem, KernelInterface $kernel)
    {
        $this->filesystem = $filesystem;
        $this->uploadsDir = $kernel->getProjectDir() . '/public/uploads/services';
    }

    #[Route('/services', name: 'app_services')]
    public function index(ServicesRepository $repository, Request $request, PaginatorInterface $paginator): Response
    {
        $searchTerm = $request->query->get('search');
        $query = $repository->createQueryBuilder('p')
            ->where('p.nom LIKE :searchTerm OR p.content LIKE :searchTerm')
            ->setParameter('searchTerm', '%' . $searchTerm . '%')
            ->getQuery();
        
        $services = $paginator->paginate(
            $query,
            $request->query->getInt('page', 1),
            6
        );

        $currentPage = $services->getCurrentPageNumber();
        $previous = $currentPage > 1 ? $currentPage - 1 : null;
        $next = $currentPage < $services->getPageCount() ? $currentPage + 1 : null;

        return $this->render('services/index.html.twig', [
            'services' => $services,
            'currentPage' => $currentPage,
            'previous' => $previous,
            'next' => $next,
        ]);
    }

    #[Route('/add_services', name: 'add_services')]
    public function add(Request $request, ManagerRegistry $doctrine): Response
    {
        $services = new Services();
        $form = $this->createForm(ServicesType::class, $services, ['is_edit' => false]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $imageFile = $form->get('image')->getData();
            if ($imageFile) {
                $newFilename = uniqid() . '.' . $imageFile->guessExtension();
                $this->filesystem->mkdir($this->uploadsDir);
                $imageFile->move($this->uploadsDir, $newFilename);
                $services->setImage($newFilename);
            }
            $em = $doctrine->getManager();
            $em->persist($services);
            $em->flush();
            return $this->redirectToRoute('all_services');
        }

        return $this->render('services/add.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/update_services/{id}', name: 'update_services')]
    public function update(ServicesRepository $repository, int $id, Request $request, ManagerRegistry $doctrine): Response
    {
        $services = $repository->find($id);
        if (!$services) {
            throw $this->createNotFoundException('Service non trouvé');
        }
        $form = $this->createForm(ServicesType::class, $services, ['is_edit' => true]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $imageFile = $form->get('image')->getData();
            if ($imageFile) {
                $oldImage = $services->getImage();
                if ($oldImage) {
                    $this->filesystem->remove($this->uploadsDir . '/' . $oldImage);
                }
                $newFilename = uniqid() . '.' . $imageFile->guessExtension();
                $this->filesystem->mkdir($this->uploadsDir);
                $imageFile->move($this->uploadsDir, $newFilename);
                $services->setImage($newFilename);
            }
            $em = $doctrine->getManager();
            $em->flush();
            return $this->redirectToRoute('all_services');
        }

        return $this->render('services/update.html.twig', [
            'form' => $form->createView(),
            'service' => $services,
        ]);
    }

    #[Route('/delete_services/{id}', name: 'delete_services')]
    public function delete(ServicesRepository $repository, int $id, ManagerRegistry $doctrine): Response
    {
        $services = $repository->find($id);
        if (!$services) {
            throw $this->createNotFoundException('Service non trouvé');
        }
        $image = $services->getImage();
        if ($image) {
            $this->filesystem->remove($this->uploadsDir . '/' . $image);
        }
        $em = $doctrine->getManager();
        $em->remove($services);
        $em->flush();
        return $this->redirectToRoute('all_services');
    }

    #[Route('/allservices', name: 'all_services')]
    public function getAllServices(ServicesRepository $repository, Request $request, PaginatorInterface $paginator): Response
    {
        $query = $repository->createQueryBuilder('p')
            ->getQuery();

        $services = $paginator->paginate(
            $query,
            $request->query->getInt('page', 1),
            6
        );

        $servicesWithUsage = [];
        foreach ($services as $service) {
            $usagePercentage = $this->getUsagePercentageForService($service);
            $servicesWithUsage[] = [
                'service' => $service,
                'usagePercentage' => $usagePercentage
            ];
        }

        $currentPage = $services->getCurrentPageNumber();
        $previous = $currentPage > 1 ? $currentPage - 1 : null;
        $next = $currentPage < $services->getPageCount() ? $currentPage + 1 : null;

        return $this->render('services/allserives.html.twig', [
            'services' => $services,
            'servicesWithUsage' => $servicesWithUsage,
            'currentPage' => $currentPage,
            'previous' => $previous,
            'next' => $next,
        ]);
    }

    private function getUsagePercentageForService($service)
    {
        return rand(1, 100);
    }

    #[Route('/serviceet/{id}', name: 'serviceet')]
    public function getServiceById(int $id, ServicesRepository $repository): Response
    {
        $service = $repository->find($id);
        if (!$service) {
            throw $this->createNotFoundException('The service with id ' . $id . ' does not exist.');
        }
        return $this->render('services/service_detail.html.twig', [
            'service' => $service,
        ]);
    }

    #[Route('/pourcentageservices', name: 'pourcentageservices')]
    public function pourcentagSservices(ServicesRepository $servicesRepository): Response
    {
        $services = $servicesRepository->findAll();
        if (!$services) {
            $services = [];
        }

        $servicesWithUsage = [];
        foreach ($services as $service) {
            $usagePercentage = $servicesRepository->getUsagePercentage($service) ?? 0;
            $servicesWithUsage[] = [
                'service' => $service,
                'usagePercentage' => $usagePercentage,
            ];
        }
        return $this->render('services/allserives.html.twig', [
            'servicesWithUsage' => $servicesWithUsage,
            'currentPage' => 1,
            'previous' => null,
            'next' => null,
        ]);
    }
}