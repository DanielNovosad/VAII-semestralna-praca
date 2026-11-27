<?php
/** @var \App\Models\Ride[] $rides */
/** @var \Framework\Support\LinkGenerator $link */
?>

<main class="vyhladavanie">
    <div class="obsah">

        <h1>Vyhľadávanie jázd</h1>
        <p class="popis">Nájdi spoločnú jazdu podľa destinácie a dátumu.</p>

        <form class="formular" id="filterForm"
              data-filter-url="<?php echo $link->url('ride.filter'); ?>">

            <div class="polia">

                <div class="pole">
                    <label for="odkial">Odkiaľ</label>
                    <input type="text"
                           id="odkial"
                           placeholder="Vyberte mesto">
                </div>

                <div class="pole">
                    <label for="kam">Kam</label>
                    <input type="text"
                           id="kam"
                           placeholder="Vyberte mesto">
                </div>

                <div class="pole">
                    <label for="datum">Dátum</label>
                    <input type="date" id="datum">
                </div>

                <div class="pole">
                    <label for="minCena">Minimálna cena (€)</label>
                    <input type="number"
                           id="minCena"
                           min="0"
                           step="0.01"
                           placeholder="Od">
                </div>

                <div class="pole">
                    <label for="maxCena">Maximálna cena (€)</label>
                    <input type="number"
                           id="maxCena"
                           min="0"
                           step="0.01"
                           placeholder="Do">
                </div>

            </div>

            <div class="formular-spodok">
                <button type="submit" class="tlacidlo modre">
                    Vyhľadať
                </button>

                <button type="reset" id="vymazatFiltre">
                    Vymazať filtre
                </button>

                <span>
                    Zobrazené výsledky:
                    <strong id="pocetVysledkov"><?php echo count($rides); ?></strong>
                </span>
            </div>

        </form>

        <div class="filtre">
            <label for="triedenie">Zoradiť podľa:</label>

            <select id="triedenie">
                <option value="none">Pôvodné poradie</option>
                <option value="priceAsc">Najnižšia cena</option>
                <option value="priceDesc">Najvyššia cena</option>
                <option value="dateAsc">Najskorší odchod</option>
                <option value="dateDesc">Najneskorší odchod</option>
            </select>
        </div>

        <p>
            <a href="<?php echo $link->url('ride.add'); ?>"
               class="tlacidlo modre">
                Pridať jazdu
            </a>
        </p>

        <section class="zoznam-jazd" id="zoznamJazd">
            <?php
            foreach ($rides as $ride) {
                ?>
                <article class="karta-jazdy">

                    <div>
                        <h2>
                            <?php
                            echo htmlspecialchars($ride->getDeparture());
                            echo " → ";
                            echo htmlspecialchars($ride->getDestination());
                            ?>
                        </h2>

                        <p>
                            <?php
                            echo date(
                                'd. m. Y · H:i',
                                strtotime($ride->getDepartureTime())
                            );
                            ?>
                        </p>

                        <div class="akcie-jazdy">

                            <a href="<?php
                            echo $link->url(
                                'ride.edit',
                                ['id' => $ride->getId()]
                            );
                            ?>" class="tlacidlo-upravit">
                                Upraviť
                            </a>

                            <form method="post"
                                  action="<?php echo $link->url('ride.delete'); ?>"
                                  onsubmit="return confirm('Naozaj chcete vymazať túto jazdu?');">

                                <input type="hidden"
                                       name="id"
                                       value="<?php echo $ride->getId(); ?>">

                                <button type="submit" class="tlacidlo-vymazat">
                                    Vymazať
                                </button>

                            </form>

                        </div>
                    </div>

                    <div class="cena">
                        <strong>
                            <?php
                            echo number_format(
                                $ride->getPrice(),
                                2,
                                ',',
                                ' '
                            );
                            ?>
                            € / osoba
                        </strong>

                        <span>
                            <?php echo $ride->getAvailableSeats(); ?>
                            voľné miesta
                        </span>
                    </div>

                </article>
                <?php
            }
            ?>
        </section>

        <p id="ziadneVysledky" style="display: none;">
            Nenašli sa žiadne jazdy podľa zadaných filtrov.
        </p>

        <p id="chybaFiltra" style="display: none;"></p>

    </div>
</main>

<script src="<?php echo $link->asset('js/rides.js'); ?>" defer></script>
