package soal4;

public class MainSoal4 {
    public static void main(String[] args) {
        Kucing kucing = new Kucing("Tom");

        System.out.println("Nama hewan: " + kucing.display());
        kucing.makan();   // method warisan dari Hewan
    }
}
