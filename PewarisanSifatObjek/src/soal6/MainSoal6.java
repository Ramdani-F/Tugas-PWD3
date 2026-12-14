package soal6;

public class MainSoal6 {
    public static void main(String[] args) {
        Komik komik = new Komik(192, "Naruto", "Masashi Kishimoto");
        Games games = new Games(40, "Mobile Legends", "Moonton");

        System.out.println("=== Info Komik ===");
        komik.getInfoProduk();

        System.out.println();
        System.out.println("=== Info Games ===");
        games.getInfoProduk();
    }
}
