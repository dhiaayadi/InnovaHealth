package controller;
import javafx.fxml.FXML;
import javafx.fxml.FXMLLoader;
import javafx.scene.Parent;
import javafx.scene.Scene;
import javafx.scene.control.TextField;
import javafx.scene.control.PasswordField;
import javafx.scene.control.Label;
import entities.User;
import javafx.stage.Stage;
import tn.esprit.controllers.homeFrontController;

import java.io.IOException;
import java.util.ArrayList;
import java.util.List;

public class LoginController {




        @FXML
        private TextField usernameField;

        @FXML
        private PasswordField passwordField;

        @FXML
        private Label messageLabel;

        @FXML
        private void handleLogin() {
            String username = usernameField.getText();
            String password = passwordField.getText();

            // List of users
            List<User> users = new ArrayList<>();
            users.add(new User(1,"admin", "admin", "admin"));
            users.add(new User(2,"user", "123456", "user"));
            users.add(new User(3,"user2", "123456", "user"));

            // Check credentials
            boolean found = false;
            for (User user : users) {
                if (user.getUsername().equals(username) && user.getPassword().equals(password)) {
                    if (!user.getRole().equals("admin")) {
                        messageLabel.setText("Welcome user!");


                    try {
                        FXMLLoader loader = new FXMLLoader(getClass().getResource("/gui/homepage.fxml"));
                        Scene scene = new Scene(loader.load());
                        homeFrontController homeFrontController = loader.getController();
                        homeFrontController.setUser(user);
                        Stage stage = (Stage) usernameField.getScene().getWindow();
                        stage.setScene(scene);
                        stage.show();
                    } catch (IOException e) {
                        e.printStackTrace();
                        messageLabel.setText("Error loading homepage.");
                        messageLabel.setStyle("-fx-text-fill: red;");
                        return;
                    }
                    found = true;
                    break;
                    } else {
                        messageLabel.setText("Welcome admin!");



                            try {
                                FXMLLoader loader = new FXMLLoader(getClass().getResource("/gui/hello-view.fxml"));
                                Scene scene = new Scene(loader.load());
                                HelloController HelloController = loader.getController();
                                HelloController.setUser(user);
                                Stage stage = (Stage) usernameField.getScene().getWindow();
                                stage.setScene(scene);
                                stage.show();
                            } catch (IOException e) {
                                e.printStackTrace();
                                messageLabel.setText("Error loading homepage.");
                                messageLabel.setStyle("-fx-text-fill: red;");
                                return;
                            }
                            found = true;
                            break;

                        }
                    }


            if (!found) {
                messageLabel.setText("Invalid credentials.");
                messageLabel.setStyle("-fx-text-fill: red;");
            }}
        }

}
