package controller;

import entite.Service;
import javafx.fxml.FXML;
import javafx.fxml.FXMLLoader;
import javafx.scene.Parent;
import javafx.scene.Scene;
import javafx.scene.control.Pagination;
import javafx.scene.layout.HBox;
import javafx.scene.layout.StackPane;
import javafx.stage.Stage;
import service.ServiceService;

import java.io.IOException;
import java.util.List;

public class FrontRendezController {

    @FXML
    private Pagination pag;

    private List<Service> services;
    private static final int ITEMS_PER_PAGE = 3;

    @FXML
    private void initialize() {
        ServiceService serviceService = new ServiceService();
        services = serviceService.readAll();

        int pageCount = (int) Math.ceil((double) services.size() / ITEMS_PER_PAGE);
        pag.setPageCount(pageCount > 0 ? pageCount : 1); // éviter 0 page
        pag.setPageFactory(this::createPage);
    }

    private StackPane createPage(int pageIndex) {
        StackPane rootPane = new StackPane();
        HBox hBox = new HBox(20); // 20px spacing entre les cards
        hBox.setStyle("-fx-alignment: center;"); // centre le HBox au milieu

        int start = pageIndex * ITEMS_PER_PAGE;
        int end = Math.min(start + ITEMS_PER_PAGE, services.size());

        for (int i = start; i < end; i++) {
            try {
                FXMLLoader loader = new FXMLLoader(getClass().getResource("/card.fxml"));
                Parent card = loader.load();
                CardController controller = loader.getController();
                controller.setData(services.get(i));
                hBox.getChildren().add(card);
            } catch (IOException e) {
                e.printStackTrace();
            }
        }

        rootPane.getChildren().add(hBox);
        return rootPane;
    }

    @FXML
    private void goHome() {
        try {
            FXMLLoader loader = new FXMLLoader(getClass().getResource("/home.fxml"));
            Parent root = loader.load();
            Stage stage = (Stage) pag.getScene().getWindow();
            stage.setScene(new Scene(root));
            stage.show();
        } catch (IOException e) {
            e.printStackTrace();
        }
    }

    @FXML
    private void handleRendezVous() {
        System.out.println("👉 Navigation vers RendezVous (à connecter si besoin)");
    }

    @FXML
    private void handleOffres() {
        System.out.println("👉 Navigation vers Offres (à connecter si besoin)");
    }

    @FXML
    private void handleSuivi() {
        System.out.println("👉 Navigation vers Suivi (à connecter si besoin)");
    }

    @FXML
    private void handleBlog() {
        System.out.println("👉 Navigation vers Blog (à connecter si besoin)");
    }

    @FXML
    private void handleContact() {
        System.out.println("👉 Navigation vers Contact (à connecter si besoin)");
    }
}
