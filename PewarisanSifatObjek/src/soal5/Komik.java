package soal5;

public class Komik extends Produk {

    public Komik(String judul, String penulis) {
        super(judul, penulis);
    }

    public void getInfoProduk() {
        System.out.println("Judul   : " + judul);
        System.out.println("Penulis : " + penulis);
    }
}
