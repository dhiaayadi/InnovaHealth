//package test;
//
//import entite.Service;
//import entite.RendezVous;
//import service.ServiceService;
//import service.RendezVousService;
//import util.DataSource;
//
//import java.sql.Date;
//import java.sql.Timestamp;
//import java.util.Scanner;
//
//public class Main {
//    public static void main(String[] args) {
//        // 🔌 Connexion à la base de données
//        DataSource ds = DataSource.getInstance();
//        System.out.println("✅ Connexion établie avec succès");
//
//        Scanner scanner = new Scanner(System.in);
//
//        // ====================== TESTS SERVICE ======================
//        System.out.println("\n🔷🔷🔷 TESTS SERVICES 🔷🔷🔷");
//
//        ServiceService serviceService = new ServiceService();
//
//        // 🟢 CREATE
//        System.out.println("\n🟢 TEST - CREATE");
//        Service s1 = new Service(
//                "ena",
//                "Séance de kiné pour douleurs musculaires",
//                new Date(System.currentTimeMillis()),
//                new Date(System.currentTimeMillis()),
//                "Santé",
//                true,
//                45,
//                100
//        );
//         serviceService.create(s1); // décommente pour insérer
//
//        // 📖 READ ALL
//        System.out.println("\n📖 TEST - READ ALL");
//        for (Service s : serviceService.readAll()) {
//            System.out.println(s);
//        }
//
//        // 🔍 READ BY ID
//        System.out.println("\n🔍 TEST - READ BY ID");
//        Service serviceById = serviceService.readById(5); // à adapter
//        if (serviceById != null) {
//            System.out.println(serviceById);
//        } else {
//            System.out.println("Aucun service trouvé avec l’ID donné.");
//        }
//
//        // 📝 UPDATE EXISTANT
//        System.out.println("\n📝 TEST - UPDATE EXISTANT");
//        int existingId = 3; // à adapter selon tes données
//        Service existingService = serviceService.readById(existingId);
//        if (existingService != null) {
//            System.out.println("AVANT MAJ : " + existingService);
//            existingService.setPrix(120);
//            existingService.setNom("marieeeeeeem");
//            existingService.setUpdated(new Date(System.currentTimeMillis()));
//            serviceService.update(existingService);
//
//            Service updatedService = serviceService.readById(existingId);
//            System.out.println("APRES MAJ : " + updatedService);
//        } else {
//            System.out.println("❌ Aucun service trouvé avec l'ID " + existingId);
//        }
//
//        // 📝 UPDATE INEXISTANT
//        System.out.println("\n🔍 TEST - UPDATE INEXISTANT");
//        Service fakeService = new Service();
//        fakeService.setId(-999);
//        serviceService.update(fakeService);
//
//        // 🗑️ SUPPRESSION INTERACTIVE
//        System.out.println("\n=== TEST DE SUPPRESSION PAR ID ===");
//        System.out.print("Entrez l'ID du service à supprimer : ");
//        int idToDelete = scanner.nextInt();
//        deleteServiceById(serviceService, idToDelete);
//
//        // ❌ TEST AVEC ID INVALIDE
//        System.out.println("\n=== TEST AVEC ID INVALIDE ===");
//        deleteServiceById(serviceService, -999);
//
//        // 📝 RE-UPDATE
//        System.out.println("\n📝 TEST - RE-UPDATE");
//        if (serviceById != null) {
//            serviceById.setPrix(120);
//            serviceById.setUpdated(new Date(System.currentTimeMillis()));
//            serviceService.update(serviceById);
//            System.out.println("✅ Service après mise à jour :");
//            System.out.println(serviceService.readById(serviceById.getId()));
//        }
//
//        // 🗑️ DELETE FINAL
//        System.out.println("\n🗑️ TEST - DELETE FINAL");
//        if (serviceById != null) {
//            serviceService.delete(serviceById);
//            System.out.println("✅ Service supprimé.");
//        }
//
//        // ✔️ LISTE FINALE
//        System.out.println("\n📋 LISTE FINALE DES SERVICES :");
//        serviceService.readAll().forEach(System.out::println);
//
//
//        // ====================== TESTS RENDEZVOUS ======================
//        System.out.println("\n🔷🔷🔷 TESTS RENDEZVOUS 🔷🔷🔷");
//
//        RendezVousService rendezVousService = new RendezVousService();
//
//        // 🟢 CREATE
//        System.out.println("\n🟢 TEST - CREATE");
//        RendezVous rv = new RendezVous(
//                2, // ID service existant
//                "Ali Ben Salah",
//                "Bilan post-opératoire",
//                "Clinique",
//                "La Marsa",
//                Timestamp.valueOf("2025-04-15 10:00:00"),
//                Timestamp.valueOf("2025-04-15 11:00:00"),
//                "22995544"
//        );
//         rendezVousService.create(rv); // décommente pour insérer
//
//        // 📖 READ ALL
//        System.out.println("\n📖 TEST - READ ALL");
//        for (RendezVous r : rendezVousService.readAll()) {
//            System.out.println(r);
//        }
//
//        // 🔍 READ BY ID
//        System.out.println("\n🔍 TEST - READ BY ID");
//        RendezVous rvById = rendezVousService.readById(2); // à adapter
//        System.out.println(rvById != null ? rvById : "Aucun rendez-vous trouvé");
//
//        // 📝 UPDATE
//        if (rvById != null) {
//            System.out.println("\n📝 TEST - UPDATE");
//            rvById.setNomClient("Ali B. Salah");
//            rvById.setAdresse("Centre Urbain Nord");
//            rvById.setTelephone("99776655");
//            rendezVousService.update(rvById);
//            System.out.println("✅ Après mise à jour : " + rendezVousService.readById(rvById.getId()));
//        } else {
//            System.out.println("❌ Impossible de mettre à jour, ID invalide.");
//        }
//
//        // 🗑️ SUPPRESSION INTERACTIVE
//        System.out.println("\n=== SUPPRESSION D’UN RENDEZ-VOUS PAR ID ===");
//        System.out.print("Entrez l’ID du rendez-vous à supprimer : ");
//        int rvIdToDelete = scanner.nextInt();
//        deleteRendezVousById(rendezVousService, rvIdToDelete);
//
//        // ❌ TEST AVEC ID INVALIDE
//        System.out.println("\n=== TEST DE SUPPRESSION AVEC ID INVALIDE ===");
//        deleteRendezVousById(rendezVousService, -123);
//    }
//
//    // =============================================
//    // 🔧 MÉTHODES UTILITAIRES POUR LES SUPPRESSIONS
//    // =============================================
//
//    private static void deleteServiceById(ServiceService service, int id) {
//        Service target = service.readById(id);
//        if (target == null) {
//            System.out.println("❌ Aucun service trouvé avec l'ID " + id);
//            return;
//        }
//
//        System.out.println("➡️ Service trouvé : " + target.getNom());
//
//        System.out.print("Confirmez la suppression (o/n) ? ");
//        Scanner scanner = new Scanner(System.in);
//        if (!scanner.nextLine().equalsIgnoreCase("o")) {
//            System.out.println("❌ Suppression annulée.");
//            return;
//        }
//
//        service.delete(target);
//
//        if (service.readById(id) == null) {
//            System.out.println("✅ Suppression réussie !");
//        } else {
//            System.out.println("❌ Échec : le service existe toujours");
//        }
//    }
//
//    private static void deleteRendezVousById(RendezVousService service, int id) {
//        RendezVous target = service.readById(id);
//        if (target == null) {
//            System.out.println("❌ Aucun rendez-vous trouvé avec l'ID " + id);
//            return;
//        }
//
//        System.out.println("➡️ Rendez-vous trouvé : " + target.getTitle() + " pour " + target.getNomClient());
//
//        System.out.print("Confirmez la suppression (o/n) ? ");
//        Scanner scanner = new Scanner(System.in);
//        if (!scanner.nextLine().equalsIgnoreCase("o")) {
//            System.out.println("❌ Suppression annulée.");
//            return;
//        }
//
//        service.delete(id);
//
//        if (service.readById(id) == null) {
//            System.out.println("✅ Rendez-vous supprimé avec succès.");
//        } else {
//            System.out.println("❌ Échec de la suppression.");
//        }
//    }
//}
//
