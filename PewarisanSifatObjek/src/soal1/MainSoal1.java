package soal1;

public class MainSoal1 {
    public static void main(String[] args) {
        Hewan[] daftar = {
            new HewanBerkakiDua(),
            new HewanBerkakiEnam(),
            new HewanBerkakiEmpat(),
            new HewanBerkakiDelapan()
        };

        System.out.println("Macam-macam hewan:");
        for (Hewan h : daftar) {
            System.out.println("- " + h.getJenis());
        }

        System.out.println("Contoh hewan:");
        for (Hewan h : daftar) {
            System.out.println("- " + h.getJenis() + ": " + h.getContoh());
        }
    }
}
