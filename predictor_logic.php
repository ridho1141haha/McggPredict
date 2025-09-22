<?php

function display_player_input_form() {
?>
    <form action="index.php" method="POST">
        <input type="hidden" name="action" value="generate_rounds">
        <div id="setupCard" class="bg-slate-800 p-6 rounded-lg shadow-lg">
            <h2 class="text-2xl font-bold mb-4 text-center text-indigo-300">1. Masukkan Nama Pemain</h2>
            <div id="playerInputs" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4 mb-6">
                <?php for ($i = 1; $i <= 8; $i++): ?>
                    <div>
                        <label for="P<?php echo $i; ?>" class="block text-gray-400 text-sm mb-1 font-medium select-none">P<?php echo $i; ?></label>
                        <input id="P<?php echo $i; ?>" name="players[]" type="text" class="w-full rounded-md bg-gray-700 border border-gray-600 placeholder-gray-500 text-gray-200 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition px-3 py-2" placeholder="Player <?php echo $i; ?> Name" required>
                    </div>
                <?php endfor; ?>
            </div>
            <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-4 rounded-md transition-transform duration-200 hover:scale-105">
              Generate Pilihan Ronde
            </button>
        </div>
    </form>
<?php
}

function display_round_selection_form($players) {
    if (count($players) !== 8 || count(array_unique($players)) !== 8) {
        echo "<p class='text-red-500 text-center mb-4'>Silakan masukkan 8 nama pemain yang unik.</p>";
        display_player_input_form();
        return;
    }
?>
    <form action="index.php" method="POST">
        <input type="hidden" name="action" value="solve">
        <?php foreach ($players as $player):
        ?>
            <input type="hidden" name="players[]" value="<?php
            echo htmlspecialchars($player);
            ?>">
        <?php
        endforeach;
        ?>

        <div id="roundsForm" class="bg-slate-800 p-6 rounded-lg shadow-lg">
            <h2 class="text-2xl font-bold mb-4 text-center text-indigo-300">2. Pilih Lawan Ronde Awal</h2>
            <div id="rounds" class="space-y-8">
                <?php
                $round_titles = ["Round I-2", "Round I-3", "Round I-4"];
                $fixed_player = $players[0];
                $other_players = array_slice($players, 1);
                ?>
                <?php foreach ($round_titles as $index => $title):
                ?>
                    <div class="space-y-4 bg-slate-700/50 p-4 rounded-md">
                        <h3 class="text-lg font-semibold text-indigo-300 select-none border-b border-slate-600 pb-2"><?php
                        echo $title;
                        ?></h3>
                        
                        <div class="flex flex-col sm:flex-row items-center gap-2 py-2">
                            <input type="text" class="w-full sm:w-auto flex-1 rounded-md bg-gray-700 border border-gray-600 text-gray-400 px-3 py-2 cursor-not-allowed" value="<?php
                            echo htmlspecialchars($fixed_player);
                            ?>" disabled>
                            <span class="text-gray-400 select-none">vs</span>
                            <select name="rounds[<?php echo $index; ?>][]" class="player-select w-full sm:w-auto flex-1 rounded-md bg-gray-800 border border-gray-600 text-gray-200 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500" required>
                                <option value="">-- select --</option>
                                <?php foreach ($other_players as $p):
                                ?>
                                    <option value="<?php
                                    echo htmlspecialchars($p);
                                    ?>"><?php
                                    echo htmlspecialchars($p);
                                    ?></option>
                                <?php
                                endforeach;
                                ?>
                            </select>
                        </div>

                        <?php for ($i = 0; $i < 3; $i++):
                        ?>
                             <div class="flex flex-col sm:flex-row items-center gap-2 py-2">
                                <select name="rounds[<?php echo $index; ?>][]" class="player-select w-full sm:w-auto flex-1 rounded-md bg-gray-800 border border-gray-600 text-gray-200 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500" required>
                                    <option value="">-- select --</option>
                                    <?php foreach ($other_players as $p):
                                    ?>
                                        <option value="<?php
                                        echo htmlspecialchars($p);
                                        ?>"><?php
                                        echo htmlspecialchars($p);
                                        ?></option>
                                    <?php
                                    endforeach;
                                    ?>
                                </select>
                                <span class="text-gray-400 select-none">vs</span>
                                <select name="rounds[<?php echo $index; ?>][]" class="player-select w-full sm:w-auto flex-1 rounded-md bg-gray-800 border border-gray-600 text-gray-200 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500" required>
                                    <option value="">-- select --</option>
                                    <?php foreach ($other_players as $p):
                                    ?>
                                        <option value="<?php
                                        echo htmlspecialchars($p);
                                        ?>"><?php
                                        echo htmlspecialchars($p);
                                        ?></option>
                                    <?php
                                    endforeach;
                                    ?>
                                </select>
                            </div>
                        <?php
                        endfor;
                        ?>
                    </div>
                <?php
                endforeach;
                ?>
            </div>
            <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-4 rounded-md mt-6 transition-transform duration-200 hover:scale-105">
              Solve Prediksi
            </button>
        </div>
    </form>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const otherPlayers = <?php echo json_encode(array_values($other_players)); ?>;
    
    document.querySelectorAll('#rounds > .space-y-4').forEach(roundContainer => {
        const selects = roundContainer.querySelectorAll('select.player-select');

        const updateOptions = () => {
            const chosenValues = new Set();
            selects.forEach(s => {
                if (s.value) {
                    chosenValues.add(s.value);
                }
            });

            selects.forEach(s => {
                const currentValue = s.value;
                let newHtml = '<option value="">-- select --</option>';
                
                otherPlayers.forEach(player => {
                    const isChosen = chosenValues.has(player);
                    const isThisSelectsValue = (player === currentValue);
                    
                    if (!isChosen || isThisSelectsValue) {
                        newHtml += `<option value="${player}" ${isThisSelectsValue ? 'selected' : ''}>${player}</option>`;
                    } else {
                        newHtml += `<option value="${player}" disabled class="text-gray-500">${player} (dipilih)</option>`;
                    }
                });
                s.innerHTML = newHtml;
            });
        };

        selects.forEach(sel => {
            sel.addEventListener('change', updateOptions);
        });

        updateOptions();
    });
});
</script>
<?php
}

function display_prediction_results($players, $rounds_data) {
    echo '<div id="output" class="mt-8 bg-slate-800 p-6 rounded-lg shadow-lg">';
    echo '<h2 class="text-2xl font-bold mb-4 text-center text-indigo-300">3. Hasil Prediksi</h2>';

    $solutions = solve_predictions($players, $rounds_data);

    if (empty($solutions)) {
        echo "<p class='text-center text-orange-400'>Tidak ditemukan solusi otomatis dengan data yang diberikan. Coba kombinasi ronde awal yang lain.</p>";
    } else {
        foreach ($solutions as $idx => $solution) {
            list($fixed, $perm) = $solution;
            
            $roundLabels = [
                4 => "II-1", 5 => "II-2", 6 => "II-4", 7 => "II-5", 8 => "II-6",
                9 => "III-1", 10 => "III-2", 11 => "III-4", 12 => "III-5", 13 => "III-6",
                14 => "IV-1", 15 => "IV-2", 16 => "IV-4", 17 => "IV-5",
            ];

            echo '<div class="bg-slate-900 p-4 rounded-lg mb-4">';
            echo "<h3 class='text-xl font-semibold text-green-400 mb-2'>Kemungkinan " . ($idx + 1) . " (Fixed Player: " . htmlspecialchars($fixed) . ")</h3>";
            echo '<pre class="text-sm whitespace-pre-wrap">';

            $full_schedule = generate_full_schedule($perm, $fixed);

            foreach ($full_schedule as $round_num => $round_matches) {
                if ($round_num < 3) continue; 

                $opponent = 'N/A';
                foreach ($round_matches as $match) {
                    if (in_array($p1, $match)) {
                        $opponent = ($match[0] === $p1) ? $match[1] : $match[0];
                        break;
                    }
                }
                if (isset($roundLabels[$round_num + 2])) {
                     echo htmlspecialchars($roundLabels[$round_num + 2]) . ": " . htmlspecialchars($opponent) . "\n";
                }
            }
            echo '</pre>';
            echo '</div>';
        }
    }

    echo '</div>';
}

$solutions = [];

function solve_predictions($players, $rounds_data) {
    global $solutions;
    $solutions = [];

    $rounds_sets = [];
    foreach ($rounds_data as $round) {
        $current_round_sets = [];
        $pair = [];
        foreach($round as $player_in_match) {
            $pair[] = $player_in_match;
            if(count($pair) == 2) {
                sort($pair);
                $current_round_sets[] = $pair;
                $pair = [];
            }
        }
        $rounds_sets[] = $current_round_sets;
    }

    foreach ($players as $fixed_player) {
        $other_players = array_filter($players, function($p) use ($fixed_player) {
            return $p !== $fixed_player;
        });

        $perms = get_permutations(array_values($other_players));

        foreach ($perms as $perm) {
            $sim_rounds = simulate_rotation($perm, $fixed_player, 3);
            
            $match = true;
            for ($i = 0; $i < 3; $i++) {
                if (!are_round_sets_equal($sim_rounds[$i], $rounds_sets[$i])) {
                    $match = false;
                    break;
                }
            }

            if ($match) {
                $solutions[] = [$fixed_player, $perm];
            }
        }
    }
    return $solutions;
}

function simulate_rotation($order, $fixed, $n_rounds) {
    $res = [];
    $arr = $order;
    for ($r = 0; $r < $n_rounds; $r++) {
        $pairs = [
            [$arr[0], $fixed],
            [$arr[1], $arr[6]],
            [$arr[2], $arr[5]],
            [$arr[3], $arr[4]],
        ];
        foreach ($pairs as &$pair) {
            sort($pair);
        }
        $res[] = $pairs;
        $arr = array_merge([$arr[6]], array_slice($arr, 0, 6));
    }
    return $res;
}

function are_round_sets_equal($round1, $round2) {
    usort($round1, function($a, $b) { return strcmp($a[0], $b[0]); });
    usort($round2, function($a, $b) { return strcmp($a[0], $b[0]); });
    return $round1 == $round2;
}

function get_permutations(array $elements) {
    if (count($elements) <= 1) {
        yield $elements;
    } else {
        foreach (get_permutations(array_slice($elements, 1)) as $permutation) {
            foreach (range(0, count($elements) - 1) as $i) {
                yield array_merge(
                    array_slice($permutation, 0, $i),
                    [$elements[0]],
                    array_slice($permutation, $i)
                );
            }
        }
    }
}

function generate_full_schedule($order, $fixed) {
    $schedule = [];
    $arr = $order;
    for ($r = 0; $r < 7; $r++) {
        $schedule[] = [
            [$arr[0], $fixed],
            [$arr[1], $arr[6]],
            [$arr[2], $arr[5]],
            [$arr[3], $arr[4]],
        ];
        $arr = array_merge([$arr[6]], array_slice($arr, 0, 6));
    }
    return $schedule;
}

?>