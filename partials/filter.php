<div class="filter-box">

    <form
    method="GET"
    class="filter-form">

        <input
        type="text"
        name="search"
        placeholder="Cari nama konsumen / bank"

        value="<?php

        echo isset($_GET['search'])
        ? $_GET['search']
        : '';

        ?>">

        <select name="bank">

            <option value="">
                Semua Bank
            </option>

            <?php

            $bank_query = mysqli_query(

                $conn,

                "SELECT DISTINCT bank
                 FROM hasil_generate"

            );

            while (

                $bank =
                mysqli_fetch_assoc(
                    $bank_query
                )

            ) {

            ?>

            <option

            value="<?php
            echo $bank['bank'];
            ?>"

            <?php

            if (

                isset($_GET['bank'])

                &&

                $_GET['bank']
                ==
                $bank['bank']

            ) {

                echo "selected";

            }

            ?>

            >

                <?php
                echo $bank['bank'];
                ?>

            </option>

            <?php } ?>

        </select>

        <button type="submit">

            Filter

        </button>

    </form>

</div>