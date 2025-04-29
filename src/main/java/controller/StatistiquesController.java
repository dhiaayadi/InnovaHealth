package controller;

import javafx.animation.FadeTransition;
import javafx.collections.FXCollections;
import javafx.collections.ObservableList;
import javafx.fxml.FXML;
import javafx.scene.chart.*;
import javafx.scene.control.Tooltip;
import javafx.util.Duration;
import util.DataSource;

import java.sql.Connection;
import java.sql.PreparedStatement;
import java.sql.ResultSet;
import java.sql.SQLException;
import java.time.LocalDate;
import java.time.format.TextStyle;
import java.util.HashMap;
import java.util.Locale;
import java.util.Map;

public class StatistiquesController {

    @FXML
    private PieChart pieChart;

    @FXML
    private BarChart<String, Number> barChart;

    @FXML
    private LineChart<String, Number> lineChart;

    private Connection cnx;

    @FXML
    public void initialize() {
        cnx = DataSource.getInstance().getConnection();
        loadPieChartData();
        loadBarChartData();
        loadLineChartData();
        applyHoverEffects();
        animateLineChart();
    }

    private void loadPieChartData() {
        ObservableList<PieChart.Data> pieChartData = FXCollections.observableArrayList();
        try {
            String query = "SELECT adresse, COUNT(*) as count FROM rendez_vous GROUP BY adresse";
            PreparedStatement pst = cnx.prepareStatement(query);
            ResultSet rs = pst.executeQuery();

            while (rs.next()) {
                pieChartData.add(new PieChart.Data(rs.getString("adresse"), rs.getInt("count")));
            }
            pieChart.setData(pieChartData);
            pieChart.setTitle("Répartition des Rendez-vous par Adresse");
            pieChart.setLabelsVisible(true);

        } catch (SQLException e) {
            e.printStackTrace();
        }
    }

    private void loadBarChartData() {
        XYChart.Series<String, Number> series = new XYChart.Series<>();
        series.setName("Rendez-vous");

        Map<String, Integer> monthCounts = new HashMap<>();

        try {
            String query = "SELECT start FROM rendez_vous";
            PreparedStatement pst = cnx.prepareStatement(query);
            ResultSet rs = pst.executeQuery();

            while (rs.next()) {
                LocalDate date = rs.getDate("start").toLocalDate();
                String month = date.getMonth().getDisplayName(TextStyle.FULL, Locale.FRENCH);
                monthCounts.put(month, monthCounts.getOrDefault(month, 0) + 1);
            }

            for (String month : monthCounts.keySet()) {
                series.getData().add(new XYChart.Data<>(month, monthCounts.get(month)));
            }

            barChart.getData().add(series);
            barChart.setTitle("Nombre de Rendez-vous par Mois");

        } catch (SQLException e) {
            e.printStackTrace();
        }
    }

    private void loadLineChartData() {
        XYChart.Series<String, Number> series = new XYChart.Series<>();
        series.setName("Évolution des Rendez-vous");

        Map<String, Integer> dayCounts = new HashMap<>();

        try {
            String query = "SELECT start FROM rendez_vous";
            PreparedStatement pst = cnx.prepareStatement(query);
            ResultSet rs = pst.executeQuery();

            while (rs.next()) {
                LocalDate date = rs.getDate("start").toLocalDate();
                String day = date.getDayOfMonth() + "/" + date.getMonthValue();
                dayCounts.put(day, dayCounts.getOrDefault(day, 0) + 1);
            }

            for (String day : dayCounts.keySet()) {
                series.getData().add(new XYChart.Data<>(day, dayCounts.get(day)));
            }

            lineChart.getData().add(series);
            lineChart.setTitle("Évolution Quotidienne des Rendez-vous");

        } catch (SQLException e) {
            e.printStackTrace();
        }
    }

    private void applyHoverEffects() {
        // PieChart hover tooltip + zoom
        for (PieChart.Data data : pieChart.getData()) {
            Tooltip tooltip = new Tooltip((int) data.getPieValue() + " rendez-vous");
            Tooltip.install(data.getNode(), tooltip);

            data.getNode().setOnMouseEntered(e -> {
                data.getNode().setScaleX(1.2);
                data.getNode().setScaleY(1.2);
            });
            data.getNode().setOnMouseExited(e -> {
                data.getNode().setScaleX(1.0);
                data.getNode().setScaleY(1.0);
            });
        }

        // BarChart hover tooltip + zoom
        for (XYChart.Series<String, Number> series : barChart.getData()) {
            for (XYChart.Data<String, Number> data : series.getData()) {
                Tooltip tooltip = new Tooltip(data.getXValue() + " : " + data.getYValue().intValue() + " rendez-vous");
                Tooltip.install(data.getNode(), tooltip);

                data.getNode().setOnMouseEntered(e -> {
                    data.getNode().setScaleX(1.2);
                    data.getNode().setScaleY(1.2);
                });
                data.getNode().setOnMouseExited(e -> {
                    data.getNode().setScaleX(1.0);
                    data.getNode().setScaleY(1.0);
                });
            }
        }

        // LineChart hover tooltip + zoom
        for (XYChart.Series<String, Number> series : lineChart.getData()) {
            for (XYChart.Data<String, Number> data : series.getData()) {
                Tooltip tooltip = new Tooltip(data.getXValue() + " : " + data.getYValue().intValue() + " rendez-vous");
                Tooltip.install(data.getNode(), tooltip);

                data.getNode().setOnMouseEntered(event -> {
                    data.getNode().setScaleX(1.4);
                    data.getNode().setScaleY(1.4);
                    FadeTransition ft = new FadeTransition(Duration.millis(300), data.getNode());
                    ft.setFromValue(1.0);
                    ft.setToValue(0.5);
                    ft.setAutoReverse(true);
                    ft.setCycleCount(2);
                    ft.play();
                });
                data.getNode().setOnMouseExited(event -> {
                    data.getNode().setScaleX(1.0);
                    data.getNode().setScaleY(1.0);
                });
            }
        }
    }

    private void animateLineChart() {
        if (!lineChart.getData().isEmpty()) {
            XYChart.Series<String, Number> series = lineChart.getData().get(0);
            for (XYChart.Data<String, Number> data : series.getData()) {
                data.getNode().setOpacity(0); // Hide points
            }

            for (int i = 0; i < series.getData().size(); i++) {
                XYChart.Data<String, Number> data = series.getData().get(i);
                FadeTransition ft = new FadeTransition(Duration.millis(500 + i * 300), data.getNode());
                ft.setFromValue(0);
                ft.setToValue(1);
                ft.setDelay(Duration.millis(i * 300));
                ft.play();
            }
        }
    }
}
