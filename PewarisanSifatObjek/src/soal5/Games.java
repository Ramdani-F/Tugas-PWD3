package soal5;

public class Games extends Produk {

    public Games(String judul, String penulis) {
        super(judul, penulis);
    }

    public void getInfoProduk() {
        System.out.println("Judul   : " + judul);
        System.out.println("Penulis : " + penulis);
    }
}
