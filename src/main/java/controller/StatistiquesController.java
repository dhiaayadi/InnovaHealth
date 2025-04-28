package controller;

import javafx.collections.FXCollections;
import javafx.collections.ObservableList;
import javafx.fxml.FXML;
import javafx.scene.chart.*;

public class StatistiquesController {

    @FXML
    private PieChart pieChart;

    @FXML
    private BarChart<String, Number> barChart;

    @FXML
    private LineChart<String, Number> lineChart;

    @FXML
    public void initialize() {
        loadPieChartData();
        loadBarChartData();
        loadLineChartData();
    }

    private void loadPieChartData() {
        ObservableList<PieChart.Data> pieChartData = FXCollections.observableArrayList(
                new PieChart.Data("Consultations", 45),
                new PieChart.Data("Soins", 25),
                new PieChart.Data("Suivi", 20),
                new PieChart.Data("Autres", 10)
        );
        pieChart.setData(pieChartData);
    }

    private void loadBarChartData() {
        XYChart.Series<String, Number> series = new XYChart.Series<>();
        series.setName("Rendez-vous");

        series.getData().add(new XYChart.Data<>("Janvier", 10));
        series.getData().add(new XYChart.Data<>("Février", 15));
        series.getData().add(new XYChart.Data<>("Mars", 8));
        series.getData().add(new XYChart.Data<>("Avril", 12));
        series.getData().add(new XYChart.Data<>("Mai", 20));

        barChart.getData().add(series);
    }

    private void loadLineChartData() {
        XYChart.Series<String, Number> series = new XYChart.Series<>();
        series.setName("Variation");

        series.getData().add(new XYChart.Data<>("01/04", 2));
        series.getData().add(new XYChart.Data<>("05/04", 5));
        series.getData().add(new XYChart.Data<>("10/04", 7));
        series.getData().add(new XYChart.Data<>("15/04", 3));
        series.getData().add(new XYChart.Data<>("20/04", 9));

        lineChart.getData().add(series);
    }
}
