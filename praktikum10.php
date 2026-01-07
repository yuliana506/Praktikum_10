<!DOCTYPE html>
<html>
    <head>
        <title>Tugas String dan Tanggal</title>
    </head>
    <body>
        <form>
            Masukkan Nama, Email dan Password <br>
            Default Nama = belajar, Email = test@gmail.com dan Password = madiun
            <br>
            Isian sata: <br>
            Nama : <input type="text" name="password"><br>
            Email: <input type="text" name="email"><br>
            Password: <input type="password" name="password"><br>
            <input type="submit" value="cek "><br>
        </form>
        <?php
            if(isset($email))
                if(empty($email))
                    print("Harap mengisi email <br>\n");
                else
                {
                    if (ereg("test@gmail.com", $email))
                        print("Alamat email $email valid <br>\n");
                    else
                        print("Alamat email $email tidak valid <br>\n");
                }

            if(isset($password))
            {
                $nama = "belajar";
                $pass_valid = crypt("madiun", $nama);
                $enkripsi = crypt($pass_valid, $nama);

                if($pass_valid == $enkripsi)
                    print("password valid");
                else
                    print("password salah");
            }
        ?>
    </body>
</html>