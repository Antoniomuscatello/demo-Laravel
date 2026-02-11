<x-patient-layout>
    <section class="bg-gradient-to-b from-slate-100 via-white to-white py-10 dark:from-gray-900 dark:via-gray-900 dark:to-gray-900">
        <div class="mx-auto flex max-w-5xl flex-col gap-4 px-4 sm:px-6 lg:px-8">
            <div>
                <h1 class="text-2xl font-semibold text-gray-900 dark:text-gray-100">
                    {{ __('Benvenuto, :name', ['name' => $patient->first_name . ' ' . $patient->last_name]) }}
                </h1>
            </div>
        </div>
    </section>

    @if(isset($upcomingAppointments))
        <section class="py-6">
            <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
                <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800">
                    <div class="border-b border-slate-200 bg-slate-50 px-6 py-4 dark:border-gray-700 dark:bg-gray-900">
                        <h2 class="text-lg font-semibold text-gray-900 dark:text-gray-100">
                            {{ __('Prossimi appuntamenti') }}
                        </h2>
                        <p class="text-sm text-gray-500 dark:text-gray-400">
                            {{ __('Tieni sotto controllo le visite programmate con il tuo medico.') }}
                        </p>
                    </div>
                    <div class="divide-y divide-slate-200 dark:divide-gray-700">
                        @forelse ($upcomingAppointments as $appointment)
                            <div class="flex flex-col gap-2 px-6 py-4 sm:flex-row sm:items-center sm:justify-between">
                                <div>
                                    <p class="text-sm font-medium text-gray-900 dark:text-gray-100">
                                        {{ $appointment->scheduled_for->timezone(config('app.timezone'))->format('d/m/Y H:i') }}
                                    </p>
                                    <p class="text-sm text-gray-600 dark:text-gray-300">
                                        {{ $appointment->type ?? __('Visita di controllo') }}
                                    </p>
                                    @if ($appointment->location)
                                        <p class="text-xs text-gray-500 dark:text-gray-400">
                                            {{ $appointment->location }}
                                        </p>
                                    @endif
                                </div>
                                <div class="flex flex-col items-start gap-2 sm:items-end">
                                    <span class="inline-flex items-center rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold uppercase tracking-wide text-emerald-700 dark:bg-emerald-900/40 dark:text-emerald-200">
                                        {{ __('NOTE') }}
                                    </span>
                                    @if ($appointment->notes)
                                        <p class="max-w-xs text-xs text-gray-500 dark:text-gray-400">
                                            {{ $appointment->notes }}
                                        </p>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <div class="px-6 py-6 text-sm text-gray-500 dark:text-gray-400">
                                {{ __('Non hai appuntamenti programmati al momento.') }}
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </section>
    @endif

    @php
        $timeRangeColors = [
            'very_low' => 'bg-rose-500',
            'low' => 'bg-orange-400',
            'in_range' => 'bg-emerald-500',
            'high' => 'bg-amber-400',
            'very_high' => 'bg-red-500',
        ];

        $timeRangeGradients = [
            'very_low' => 'from-rose-400 via-rose-500 to-rose-600',
            'low' => 'from-orange-300 via-orange-400 to-orange-500',
            'in_range' => 'from-emerald-400 via-emerald-500 to-emerald-600',
            'high' => 'from-amber-300 via-amber-400 to-amber-500',
            'very_high' => 'from-red-400 via-red-500 to-red-600',
        ];

        $timeRangeLabels = [
            'very_low' => __('Molto basso (<54 mg/dL)'),
            'low' => __('Basso (54-70 mg/dL)'),
            'in_range' => __('In range (70-180 mg/dL)'),
            'high' => __('Alto (180-250 mg/dL)'),
            'very_high' => __('Molto alto (>250 mg/dL)'),
        ];

        $episodeLabels = [
            'breakfast' => ['label' => __('Colazione'), 'time' => '06:00-10:00'],
            'lunch' => ['label' => __('Pranzo'), 'time' => '11:00-15:00'],
            'dinner' => ['label' => __('Cena'), 'time' => '16:00-22:00'],
            'night' => ['label' => __('Notte'), 'time' => '22:00-06:00'],
        ];

        $mealPlanner = [
            'breakfast' => [
                'label' => __('Colazione'),
                'hour' => 8,
                'default' => 'light',
                'options' => [
                    ['id' => 'light', 'label' => __('Yogurt e frutta fresca'), 'carbs' => 25, 'impact' => 18, 'spread' => 1.4],
                    ['id' => 'standard', 'label' => __('Pane integrale, marmellata e spremuta'), 'carbs' => 45, 'impact' => 34, 'spread' => 1.7],
                    ['id' => 'rich', 'label' => __('Cornetto, cappuccino e succo'), 'carbs' => 65, 'impact' => 48, 'spread' => 2.0],
                    ['id' => 'protein', 'label' => __('Uova strapazzate con pane tostato'), 'carbs' => 30, 'impact' => 20, 'spread' => 1.5],
                    ['id' => 'oatmeal', 'label' => __('Porridge d’avena con frutta secca'), 'carbs' => 50, 'impact' => 28, 'spread' => 1.6],
                    ['id' => 'pancake', 'label' => __('Pancake con sciroppo d’acero'), 'carbs' => 70, 'impact' => 52, 'spread' => 2.2],
                    ['id' => 'smoothie_bowl', 'label' => __('Smoothie bowl ai frutti rossi'), 'carbs' => 42, 'impact' => 26, 'spread' => 1.5],
                    ['id' => 'cereal_classic', 'label' => __('Cereali integrali con latte'), 'carbs' => 55, 'impact' => 33, 'spread' => 1.6],
                    ['id' => 'french_toast', 'label' => __('French toast con sciroppo'), 'carbs' => 68, 'impact' => 50, 'spread' => 2.1],
                    ['id' => 'waffles', 'label' => __('Waffle con frutta'), 'carbs' => 64, 'impact' => 46, 'spread' => 2.0],
                    ['id' => 'bagel_creamcheese', 'label' => __('Bagel con cream cheese'), 'carbs' => 58, 'impact' => 40, 'spread' => 1.9],
                    ['id' => 'croissant_marmalade', 'label' => __('Croissant con marmellata'), 'carbs' => 52, 'impact' => 38, 'spread' => 1.8],
                    ['id' => 'brioche_burro', 'label' => __('Brioche e burro'), 'carbs' => 48, 'impact' => 34, 'spread' => 1.7],
                    ['id' => 'muffin_blueberry', 'label' => __('Muffin ai mirtilli'), 'carbs' => 46, 'impact' => 32, 'spread' => 1.6],
                    ['id' => 'granola_greek', 'label' => __('Granola con yogurt greco'), 'carbs' => 44, 'impact' => 28, 'spread' => 1.5],
                    ['id' => 'toast_avocado', 'label' => __('Pane tostato con avocado e limone'), 'carbs' => 35, 'impact' => 20, 'spread' => 1.4],
                    ['id' => 'focaccia_olive', 'label' => __('Focaccia alle olive'), 'carbs' => 47, 'impact' => 30, 'spread' => 1.6],
                    ['id' => 'biscotti_latte', 'label' => __('Biscotti integrali con latte'), 'carbs' => 49, 'impact' => 31, 'spread' => 1.6],
                    ['id' => 'yogurt_miele', 'label' => __('Yogurt con miele e noci'), 'carbs' => 28, 'impact' => 18, 'spread' => 1.3],
                    ['id' => 'fruit_salad', 'label' => __('Macedonia di frutta'), 'carbs' => 32, 'impact' => 16, 'spread' => 1.2],
                    ['id' => 'eggs_bacon', 'label' => __('Uova e bacon con pane'), 'carbs' => 36, 'impact' => 22, 'spread' => 1.5],
                    ['id' => 'porridge_chia', 'label' => __('Porridge con semi di chia'), 'carbs' => 43, 'impact' => 25, 'spread' => 1.5],
                    ['id' => 'crepes_nutella', 'label' => __('Crêpes alla nocciolata'), 'carbs' => 62, 'impact' => 46, 'spread' => 2.1],
                    ['id' => 'brioche_crema', 'label' => __('Brioche alla crema'), 'carbs' => 54, 'impact' => 37, 'spread' => 1.8],
                    ['id' => 'cereal_choco', 'label' => __('Cereali al cioccolato'), 'carbs' => 60, 'impact' => 40, 'spread' => 1.9],
                    ['id' => 'club_sandwich_mattina', 'label' => __('Club sandwich mattutino'), 'carbs' => 42, 'impact' => 26, 'spread' => 1.5],
                    ['id' => 'cappuccino_biscotti', 'label' => __('Cappuccino e biscotti'), 'carbs' => 40, 'impact' => 24, 'spread' => 1.4],
                    ['id' => 'latte_macchiato', 'label' => __('Latte macchiato e brioche secca'), 'carbs' => 41, 'impact' => 26, 'spread' => 1.5],
                    ['id' => 'ricotta_miele', 'label' => __('Ricotta, miele e frutta secca'), 'carbs' => 27, 'impact' => 17, 'spread' => 1.3],
                    ['id' => 'quinoa_breakfast', 'label' => __('Ciotola di quinoa, mela e cannella'), 'carbs' => 38, 'impact' => 22, 'spread' => 1.4],
                    ['id' => 'chia_pudding', 'label' => __('Budino di chia con latte di cocco'), 'carbs' => 29, 'impact' => 18, 'spread' => 1.3],
                    ['id' => 'barley_coffee', 'label' => __('Caffè d’orzo e biscotti secchi'), 'carbs' => 33, 'impact' => 20, 'spread' => 1.4],
                    ['id' => 'tea_biscuits', 'label' => __('Tè verde e biscotti cereali'), 'carbs' => 31, 'impact' => 18, 'spread' => 1.3],
                    ['id' => 'smoothie_green', 'label' => __('Smoothie verde con spinaci e kiwi'), 'carbs' => 30, 'impact' => 16, 'spread' => 1.2],
                    ['id' => 'burrito_breakfast', 'label' => __('Breakfast burrito con uova'), 'carbs' => 52, 'impact' => 36, 'spread' => 1.8],
                    ['id' => 'omelette_formaggio', 'label' => __('Omelette al formaggio con pane'), 'carbs' => 34, 'impact' => 20, 'spread' => 1.4],
                    ['id' => 'rice_cake', 'label' => __('Gallette di riso con marmellata'), 'carbs' => 37, 'impact' => 22, 'spread' => 1.4],
                    ['id' => 'cornflakes', 'label' => __('Cornflakes e latte scremato'), 'carbs' => 48, 'impact' => 30, 'spread' => 1.6],
                    ['id' => 'lassi_mango', 'label' => __('Lassi al mango'), 'carbs' => 35, 'impact' => 21, 'spread' => 1.4],
                    ['id' => 'pancake_protein', 'label' => __('Pancake proteici con banana'), 'carbs' => 55, 'impact' => 34, 'spread' => 1.7],
                    ['id' => 'toast_peanut', 'label' => __('Toast con burro di arachidi e banana'), 'carbs' => 44, 'impact' => 28, 'spread' => 1.6],
                    ['id' => 'waffle_integrale', 'label' => __('Waffle integrali e miele'), 'carbs' => 58, 'impact' => 38, 'spread' => 1.8],
                    ['id' => 'croissant_integrale', 'label' => __('Croissant integrale e spremuta'), 'carbs' => 49, 'impact' => 32, 'spread' => 1.6],
                    ['id' => 'donut_classic', 'label' => __('Ciambella zuccherata'), 'carbs' => 60, 'impact' => 44, 'spread' => 2.0],
                    ['id' => 'cereal_glutenfree', 'label' => __('Muesli senza glutine e latte di mandorla'), 'carbs' => 43, 'impact' => 26, 'spread' => 1.5],
                    ['id' => 'yogurt_soia', 'label' => __('Yogurt di soia e granola'), 'carbs' => 33, 'impact' => 20, 'spread' => 1.3],
                    ['id' => 'muffin_integrale', 'label' => __('Muffin integrale alle mele'), 'carbs' => 40, 'impact' => 26, 'spread' => 1.5],
                    ['id' => 'granita_limone', 'label' => __('Granita al limone e brioche'), 'carbs' => 58, 'impact' => 40, 'spread' => 1.9],
                    ['id' => 'frutta_disidratata', 'label' => __('Frutta disidratata e mandorle'), 'carbs' => 28, 'impact' => 16, 'spread' => 1.2],
                    ['id' => 'breakfast_salato', 'label' => __('Piattino salato con formaggio fresco'), 'carbs' => 22, 'impact' => 12, 'spread' => 1.2],
                    ['id' => 'none', 'label' => __('Salto la colazione'), 'carbs' => 0, 'impact' => 0, 'spread' => 1],
                ],
            ],
            'lunch' => [
                'label' => __('Pranzo'),
                'hour' => 13,
                'default' => 'balanced',
                'options' => [
                    ['id' => 'balanced', 'label' => __('Pasta integrale con verdure e olio EVO'), 'carbs' => 60, 'impact' => 38, 'spread' => 2.2],
                    ['id' => 'highcarb', 'label' => __('Pizza margherita'), 'carbs' => 85, 'impact' => 60, 'spread' => 2.4],
                    ['id' => 'risotto', 'label' => __('Risotto allo zafferano con parmigiano'), 'carbs' => 75, 'impact' => 52, 'spread' => 2.3],
                    ['id' => 'protein', 'label' => __('Insalata con pollo, ceci e pane'), 'carbs' => 45, 'impact' => 26, 'spread' => 1.8],
                    ['id' => 'sandwich', 'label' => __('Panino integrale con tacchino e frutta'), 'carbs' => 55, 'impact' => 32, 'spread' => 1.9],
                    ['id' => 'legumes', 'label' => __('Zuppa di legumi con crostini'), 'carbs' => 48, 'impact' => 28, 'spread' => 1.7],
                    ['id' => 'couscous', 'label' => __('Cous cous con verdure mediterranee'), 'carbs' => 58, 'impact' => 35, 'spread' => 2.0],
                    ['id' => 'lasagna', 'label' => __('Lasagna alla bolognese'), 'carbs' => 82, 'impact' => 58, 'spread' => 2.5],
                    ['id' => 'gnocchi', 'label' => __('Gnocchi al pomodoro'), 'carbs' => 70, 'impact' => 45, 'spread' => 2.1],
                    ['id' => 'farro', 'label' => __('Insalata di farro e verdure'), 'carbs' => 52, 'impact' => 30, 'spread' => 1.9],
                    ['id' => 'piadina', 'label' => __('Piadina integrale e prosciutto'), 'carbs' => 66, 'impact' => 42, 'spread' => 2.1],
                    ['id' => 'sushi', 'label' => __('Sushi misto (8 pezzi)'), 'carbs' => 62, 'impact' => 40, 'spread' => 2.0],
                    ['id' => 'bowl_salmon', 'label' => __('Poké bowl con salmone e riso'), 'carbs' => 68, 'impact' => 42, 'spread' => 2.1],
                    ['id' => 'burger', 'label' => __('Burger con patate al forno'), 'carbs' => 74, 'impact' => 48, 'spread' => 2.2],
                    ['id' => 'arrosto', 'label' => __('Arrosto di tacchino con patate'), 'carbs' => 50, 'impact' => 32, 'spread' => 2.0],
                    ['id' => 'minestrone', 'label' => __('Minestrone con riso'), 'carbs' => 46, 'impact' => 26, 'spread' => 1.7],
                    ['id' => 'polenta', 'label' => __('Polenta con funghi'), 'carbs' => 72, 'impact' => 47, 'spread' => 2.3],
                    ['id' => 'quiche', 'label' => __('Quiche alle verdure'), 'carbs' => 44, 'impact' => 28, 'spread' => 1.8],
                    ['id' => 'grano_saraceno', 'label' => __('Grano saraceno con ceci e spinaci'), 'carbs' => 50, 'impact' => 29, 'spread' => 1.8],
                    ['id' => 'pasta_pesto', 'label' => __('Pasta al pesto ligure'), 'carbs' => 68, 'impact' => 44, 'spread' => 2.2],
                    ['id' => 'tortellini', 'label' => __('Tortellini in brodo'), 'carbs' => 61, 'impact' => 38, 'spread' => 2.0],
                    ['id' => 'paella', 'label' => __('Paella di mare'), 'carbs' => 73, 'impact' => 48, 'spread' => 2.3],
                    ['id' => 'tajine', 'label' => __('Tajine di pollo e cous cous'), 'carbs' => 64, 'impact' => 40, 'spread' => 2.1],
                    ['id' => 'wrap', 'label' => __('Wrap integrale con salmone'), 'carbs' => 54, 'impact' => 34, 'spread' => 1.9],
                    ['id' => 'piatto_freddo', 'label' => __('Piatto freddo con bresaola e grana'), 'carbs' => 32, 'impact' => 18, 'spread' => 1.5],
                    ['id' => 'melanzane_griglia', 'label' => __('Melanzane grigliate, cous cous e feta'), 'carbs' => 48, 'impact' => 28, 'spread' => 1.8],
                    ['id' => 'insalata_nizzarda', 'label' => __('Insalata nizzarda con patate'), 'carbs' => 39, 'impact' => 22, 'spread' => 1.6],
                    ['id' => 'panino_vegetariano', 'label' => __('Panino vegetariano con hummus'), 'carbs' => 58, 'impact' => 34, 'spread' => 1.9],
                    ['id' => 'riso_fritto', 'label' => __('Riso fritto con verdure'), 'carbs' => 67, 'impact' => 44, 'spread' => 2.1],
                    ['id' => 'tempeh', 'label' => __('Tempeh con noodles di riso'), 'carbs' => 63, 'impact' => 40, 'spread' => 2.0],
                    ['id' => 'spaghetti_vongole', 'label' => __('Spaghetti alle vongole'), 'carbs' => 62, 'impact' => 39, 'spread' => 2.0],
                    ['id' => 'ceviche', 'label' => __('Ceviche con patata dolce'), 'carbs' => 45, 'impact' => 25, 'spread' => 1.7],
                    ['id' => 'zuppa_miso', 'label' => __('Zuppa di miso e riso bianco'), 'carbs' => 43, 'impact' => 24, 'spread' => 1.6],
                    ['id' => 'piatto_indiano', 'label' => __('Pollo tikka con riso basmati'), 'carbs' => 70, 'impact' => 46, 'spread' => 2.2],
                    ['id' => 'insalata_pasta', 'label' => __('Insalata di pasta fredda'), 'carbs' => 65, 'impact' => 40, 'spread' => 2.0],
                    ['id' => 'frittata_verdure', 'label' => __('Frittata di verdure con pane'), 'carbs' => 42, 'impact' => 24, 'spread' => 1.7],
                    ['id' => 'spezzatino', 'label' => __('Spezzatino con polenta'), 'carbs' => 76, 'impact' => 50, 'spread' => 2.4],
                    ['id' => 'pasta_fagioli', 'label' => __('Pasta e fagioli'), 'carbs' => 58, 'impact' => 34, 'spread' => 1.9],
                    ['id' => 'poke_tofu', 'label' => __('Poké bowl al tofu e riso integrale'), 'carbs' => 70, 'impact' => 42, 'spread' => 2.1],
                    ['id' => 'burrito_mex', 'label' => __('Burrito messicano con riso'), 'carbs' => 78, 'impact' => 50, 'spread' => 2.3],
                    ['id' => 'ramen', 'label' => __('Ramen con uovo e verdure'), 'carbs' => 82, 'impact' => 56, 'spread' => 2.4],
                    ['id' => 'pollo_curry', 'label' => __('Pollo al curry con riso jasmine'), 'carbs' => 74, 'impact' => 48, 'spread' => 2.2],
                    ['id' => 'risotto_zucca', 'label' => __('Risotto alla zucca e amaretti'), 'carbs' => 68, 'impact' => 44, 'spread' => 2.2],
                    ['id' => 'insalata_lenticchie', 'label' => __('Insalata di lenticchie e cereali'), 'carbs' => 50, 'impact' => 28, 'spread' => 1.8],
                    ['id' => 'noodles_udon', 'label' => __('Udon saltati con verdure'), 'carbs' => 69, 'impact' => 45, 'spread' => 2.1],
                    ['id' => 'carbonara_vegetale', 'label' => __('Carbonara di zucchine'), 'carbs' => 60, 'impact' => 36, 'spread' => 2.0],
                    ['id' => 'piatto_sardo', 'label' => __('Malloreddus alla campidanese'), 'carbs' => 77, 'impact' => 52, 'spread' => 2.3],
                    ['id' => 'pasta_cozze', 'label' => __('Pasta con cozze e pomodorini'), 'carbs' => 63, 'impact' => 38, 'spread' => 2.0],
                    ['id' => 'insalata_cavolo', 'label' => __('Insalata di cavolo cappuccio e mele'), 'carbs' => 36, 'impact' => 20, 'spread' => 1.6],
                    ['id' => 'arrosto_vitello', 'label' => __('Arrosto di vitello con patate novelle'), 'carbs' => 58, 'impact' => 36, 'spread' => 2.0],
                    ['id' => 'gnocchi_zucca', 'label' => __('Gnocchi di zucca e burro'), 'carbs' => 66, 'impact' => 42, 'spread' => 2.1],
                    ['id' => 'none', 'label' => __('Salto il pranzo'), 'carbs' => 0, 'impact' => 0, 'spread' => 1],
                ],
            ],
            'dinner' => [
                'label' => __('Cena'),
                'hour' => 19,
                'default' => 'balanced',
                'options' => [
                    ['id' => 'balanced', 'label' => __('Pesce al forno con patate e insalata'), 'carbs' => 45, 'impact' => 28, 'spread' => 2.0],
                    ['id' => 'light', 'label' => __('Zuppa di legumi e verdure'), 'carbs' => 30, 'impact' => 18, 'spread' => 1.7],
                    ['id' => 'highcarb', 'label' => __('Pasta alla carbonara'), 'carbs' => 70, 'impact' => 48, 'spread' => 2.3],
                    ['id' => 'meat', 'label' => __('Carne bianca con riso basmati'), 'carbs' => 50, 'impact' => 30, 'spread' => 2.1],
                    ['id' => 'vegetarian', 'label' => __('Parmigiana di melanzane con pane'), 'carbs' => 58, 'impact' => 36, 'spread' => 2.0],
                    ['id' => 'salad', 'label' => __('Insalatona con quinoa e legumi'), 'carbs' => 35, 'impact' => 22, 'spread' => 1.6],
                    ['id' => 'zuppa_piselli', 'label' => __('Zuppa di piselli e crostini'), 'carbs' => 28, 'impact' => 16, 'spread' => 1.5],
                    ['id' => 'risotto_funghi', 'label' => __('Risotto ai funghi porcini'), 'carbs' => 63, 'impact' => 40, 'spread' => 2.2],
                    ['id' => 'cena_orientale', 'label' => __('Tofu saltato con riso jasmine'), 'carbs' => 55, 'impact' => 32, 'spread' => 2.0],
                    ['id' => 'salmone_griglia', 'label' => __('Salmone alla griglia con cous cous'), 'carbs' => 48, 'impact' => 28, 'spread' => 2.0],
                    ['id' => 'pollo_arrosto', 'label' => __('Pollo arrosto e patate dolci'), 'carbs' => 44, 'impact' => 26, 'spread' => 1.9],
                    ['id' => 'tortino_patate', 'label' => __('Tortino di patate e verdure'), 'carbs' => 53, 'impact' => 32, 'spread' => 2.0],
                    ['id' => 'spaghetti_mare', 'label' => __('Spaghetti allo scoglio'), 'carbs' => 66, 'impact' => 44, 'spread' => 2.3],
                    ['id' => 'insalata_greca', 'label' => __('Insalata greca con pane pita'), 'carbs' => 38, 'impact' => 22, 'spread' => 1.7],
                    ['id' => 'crema_zucca', 'label' => __('Crema di zucca con crostini'), 'carbs' => 33, 'impact' => 18, 'spread' => 1.6],
                    ['id' => 'cena_mex', 'label' => __('Fajitas di pollo e tortillas'), 'carbs' => 62, 'impact' => 40, 'spread' => 2.1],
                    ['id' => 'spezzatino_legumi', 'label' => __('Spezzatino vegetariano di legumi'), 'carbs' => 42, 'impact' => 24, 'spread' => 1.8],
                    ['id' => 'minestra_orzo', 'label' => __('Minestra d’orzo e verdure'), 'carbs' => 37, 'impact' => 20, 'spread' => 1.6],
                    ['id' => 'pasta_tonno', 'label' => __('Pasta al tonno e olive'), 'carbs' => 60, 'impact' => 38, 'spread' => 2.1],
                    ['id' => 'burger_vegetale', 'label' => __('Burger vegetale con patate'), 'carbs' => 52, 'impact' => 32, 'spread' => 2.0],
                    ['id' => 'strudel_salty', 'label' => __('Strudel salato con verdure e formaggio'), 'carbs' => 50, 'impact' => 30, 'spread' => 2.0],
                    ['id' => 'cevapcici', 'label' => __('Ćevapčići con pane pita'), 'carbs' => 54, 'impact' => 34, 'spread' => 2.0],
                    ['id' => 'poke_gamberi', 'label' => __('Poké bowl con gamberi'), 'carbs' => 57, 'impact' => 34, 'spread' => 2.0],
                    ['id' => 'insalata_salmone', 'label' => __('Insalata di salmone affumicato e patata'), 'carbs' => 36, 'impact' => 20, 'spread' => 1.7],
                    ['id' => 'gnocchi_spinaci', 'label' => __('Gnocchi agli spinaci'), 'carbs' => 64, 'impact' => 40, 'spread' => 2.2],
                    ['id' => 'pasta_norma', 'label' => __('Pasta alla norma'), 'carbs' => 68, 'impact' => 44, 'spread' => 2.2],
                    ['id' => 'pad_thai', 'label' => __('Pad Thai con gamberi'), 'carbs' => 70, 'impact' => 46, 'spread' => 2.3],
                    ['id' => 'polpette_lenticchie', 'label' => __('Polpette di lenticchie e cous cous'), 'carbs' => 48, 'impact' => 28, 'spread' => 1.9],
                    ['id' => 'risotto_barbabietola', 'label' => __('Risotto alla barbabietola'), 'carbs' => 59, 'impact' => 36, 'spread' => 2.1],
                    ['id' => 'ramen_light', 'label' => __('Ramen leggero con miso'), 'carbs' => 68, 'impact' => 42, 'spread' => 2.2],
                    ['id' => 'pollo_zucchine', 'label' => __('Pollo e zucchine con riso basmati'), 'carbs' => 52, 'impact' => 30, 'spread' => 2.0],
                    ['id' => 'polpo_patate', 'label' => __('Insalata di polpo e patate'), 'carbs' => 34, 'impact' => 20, 'spread' => 1.7],
                    ['id' => 'pasta_broccoli', 'label' => __('Pasta con broccoli e acciughe'), 'carbs' => 58, 'impact' => 35, 'spread' => 2.0],
                    ['id' => 'tacos_pesce', 'label' => __('Tacos di pesce e salsa yogurt'), 'carbs' => 56, 'impact' => 34, 'spread' => 2.0],
                    ['id' => 'risotto_mare', 'label' => __('Risotto ai frutti di mare'), 'carbs' => 65, 'impact' => 42, 'spread' => 2.2],
                    ['id' => 'pasta_piselli', 'label' => __('Pasta e piselli alla romana'), 'carbs' => 55, 'impact' => 32, 'spread' => 2.0],
                    ['id' => 'zuppa_cipolle', 'label' => __('Zuppa di cipolle gratinata'), 'carbs' => 40, 'impact' => 24, 'spread' => 1.8],
                    ['id' => 'pollo_tandoori', 'label' => __('Pollo tandoori con naan'), 'carbs' => 62, 'impact' => 38, 'spread' => 2.1],
                    ['id' => 'tempeh_legumi', 'label' => __('Tempeh con legumi e riso rosso'), 'carbs' => 53, 'impact' => 30, 'spread' => 1.9],
                    ['id' => 'cena_light', 'label' => __('Vellutata di carote e yogurt greco'), 'carbs' => 27, 'impact' => 14, 'spread' => 1.4],
                    ['id' => 'pasta_sgombro', 'label' => __('Pasta con sgombro e pomodorini'), 'carbs' => 57, 'impact' => 34, 'spread' => 2.0],
                    ['id' => 'frittura_leggera', 'label' => __('Frittura leggera di calamari con riso'), 'carbs' => 60, 'impact' => 38, 'spread' => 2.1],
                    ['id' => 'insalata_farro', 'label' => __('Insalata di farro e feta'), 'carbs' => 41, 'impact' => 24, 'spread' => 1.8],
                    ['id' => 'brodetto', 'label' => __('Brodetto di pesce e pane'), 'carbs' => 49, 'impact' => 30, 'spread' => 2.0],
                    ['id' => 'tofu_teriyaki', 'label' => __('Tofu teriyaki con riso'), 'carbs' => 58, 'impact' => 34, 'spread' => 2.0],
                    ['id' => 'pasta_pomodorini', 'label' => __('Spaghetti al pomodorino fresco'), 'carbs' => 54, 'impact' => 30, 'spread' => 1.9],
                    ['id' => 'ratatouille', 'label' => __('Ratatouille con pane integrale'), 'carbs' => 39, 'impact' => 22, 'spread' => 1.7],
                    ['id' => 'insalata_tonno', 'label' => __('Insalata di tonno e fagioli cannellini'), 'carbs' => 33, 'impact' => 18, 'spread' => 1.6],
                    ['id' => 'bibimbap', 'label' => __('Bibimbap con riso e verdure'), 'carbs' => 66, 'impact' => 42, 'spread' => 2.2],
                    ['id' => 'gnocchi_ricotta', 'label' => __('Gnocchi di ricotta e spinaci'), 'carbs' => 59, 'impact' => 36, 'spread' => 2.1],
                    ['id' => 'cena_senza_carb', 'label' => __('Piatto proteico leggero (senza carboidrati)'), 'carbs' => 8, 'impact' => 4, 'spread' => 1.2],
                    ['id' => 'none', 'label' => __('Cena leggera (solo verdure)'), 'carbs' => 12, 'impact' => 8, 'spread' => 1.4],
                ],
            ],
            'snack' => [
                'label' => __('Spuntino'),
                'hour' => 16,
                'default' => 'fruit',
                'options' => [
                    ['id' => 'fruit', 'label' => __('Frutta fresca di stagione'), 'carbs' => 20, 'impact' => 14, 'spread' => 1.2],
                    ['id' => 'yogurt', 'label' => __('Yogurt greco con miele'), 'carbs' => 15, 'impact' => 10, 'spread' => 1.1],
                    ['id' => 'nuts', 'label' => __('Frutta secca e semi'), 'carbs' => 8, 'impact' => 4, 'spread' => 1.0],
                    ['id' => 'dessert', 'label' => __('Dolcetto confezionato'), 'carbs' => 35, 'impact' => 32, 'spread' => 1.6],
                    ['id' => 'proteinbar', 'label' => __('Barretta proteica con fibre'), 'carbs' => 22, 'impact' => 15, 'spread' => 1.3],
                    ['id' => 'smoothie', 'label' => __('Smoothie yogurt e frutti rossi'), 'carbs' => 30, 'impact' => 20, 'spread' => 1.4],
                    ['id' => 'cracker_integrale', 'label' => __('Cracker integrali e formaggio'), 'carbs' => 16, 'impact' => 10, 'spread' => 1.1],
                    ['id' => 'barretta_cereali', 'label' => __('Barretta ai cereali e miele'), 'carbs' => 24, 'impact' => 16, 'spread' => 1.3],
                    ['id' => 'gelato_fruit', 'label' => __('Gelato alla frutta'), 'carbs' => 28, 'impact' => 18, 'spread' => 1.4],
                    ['id' => 'gelato_crema', 'label' => __('Gelato alla crema'), 'carbs' => 34, 'impact' => 24, 'spread' => 1.5],
                    ['id' => 'pane_somm', 'label' => __('Pane e sommacco con hummus'), 'carbs' => 18, 'impact' => 11, 'spread' => 1.2],
                    ['id' => 'grissini', 'label' => __('Grissini integrali e prosciutto'), 'carbs' => 22, 'impact' => 14, 'spread' => 1.3],
                    ['id' => 'edamame', 'label' => __('Edamame al vapore'), 'carbs' => 14, 'impact' => 8, 'spread' => 1.1],
                    ['id' => 'chips_mais', 'label' => __('Chips di mais e guacamole'), 'carbs' => 32, 'impact' => 22, 'spread' => 1.5],
                    ['id' => 'brownie', 'label' => __('Brownie al cioccolato'), 'carbs' => 38, 'impact' => 30, 'spread' => 1.7],
                    ['id' => 'banana_peanut', 'label' => __('Banana e crema di arachidi'), 'carbs' => 27, 'impact' => 18, 'spread' => 1.4],
                    ['id' => 'ricotta_cannella', 'label' => __('Ricotta e cannella'), 'carbs' => 10, 'impact' => 6, 'spread' => 1.0],
                    ['id' => 'pane_noci', 'label' => __('Pane alle noci con miele'), 'carbs' => 26, 'impact' => 18, 'spread' => 1.4],
                    ['id' => 'yogurt_frutti', 'label' => __('Yogurt magro ai frutti di bosco'), 'carbs' => 18, 'impact' => 12, 'spread' => 1.2],
                    ['id' => 'smoothie_verde', 'label' => __('Smoothie verde mela e spinaci'), 'carbs' => 22, 'impact' => 14, 'spread' => 1.3],
                    ['id' => 'torta_mele', 'label' => __('Fetta di torta alle mele'), 'carbs' => 33, 'impact' => 24, 'spread' => 1.6],
                    ['id' => 'budino_chia', 'label' => __('Budino di chia e cacao'), 'carbs' => 19, 'impact' => 12, 'spread' => 1.2],
                    ['id' => 'granita_mandorla', 'label' => __('Granita alla mandorla'), 'carbs' => 30, 'impact' => 20, 'spread' => 1.4],
                    ['id' => 'gelatina_frutta', 'label' => __('Gelatina di frutta con panna'), 'carbs' => 29, 'impact' => 18, 'spread' => 1.4],
                    ['id' => 'cioccolato_fondente', 'label' => __('Cioccolato fondente 70%'), 'carbs' => 12, 'impact' => 8, 'spread' => 1.1],
                    ['id' => 'yogurt_soia_mandorle', 'label' => __('Yogurt di soia e mandorle'), 'carbs' => 17, 'impact' => 10, 'spread' => 1.2],
                    ['id' => 'barretta_dattili', 'label' => __('Barretta datteri e noci'), 'carbs' => 25, 'impact' => 17, 'spread' => 1.3],
                    ['id' => 'spiedini_frutta', 'label' => __('Spiedini di frutta e formaggio'), 'carbs' => 18, 'impact' => 11, 'spread' => 1.2],
                    ['id' => 'crostata', 'label' => __('Crostata alla marmellata'), 'carbs' => 36, 'impact' => 26, 'spread' => 1.6],
                    ['id' => 'cracker_ceci', 'label' => __('Cracker di ceci e avocado'), 'carbs' => 21, 'impact' => 13, 'spread' => 1.2],
                    ['id' => 'sorbetto', 'label' => __('Sorbetto al limone'), 'carbs' => 24, 'impact' => 16, 'spread' => 1.3],
                    ['id' => 'smoothie_proteico', 'label' => __('Smoothie proteico al cacao'), 'carbs' => 18, 'impact' => 12, 'spread' => 1.2],
                    ['id' => 'pane_uvetta', 'label' => __('Pane all’uvetta e ricotta'), 'carbs' => 28, 'impact' => 18, 'spread' => 1.4],
                    ['id' => 'popcorn', 'label' => __('Popcorn leggermente salati'), 'carbs' => 15, 'impact' => 8, 'spread' => 1.1],
                    ['id' => 'gelato_light', 'label' => __('Gelato light allo yogurt'), 'carbs' => 26, 'impact' => 16, 'spread' => 1.3],
                    ['id' => 'ciambelline_vino', 'label' => __('Ciambelline al vino'), 'carbs' => 30, 'impact' => 20, 'spread' => 1.4],
                    ['id' => 'smoothie_mango', 'label' => __('Frullato mango e latte di cocco'), 'carbs' => 32, 'impact' => 20, 'spread' => 1.4],
                    ['id' => 'verdure_crude', 'label' => __('Bastoncini di verdura e hummus'), 'carbs' => 14, 'impact' => 7, 'spread' => 1.1],
                    ['id' => 'cracker_sesamo', 'label' => __('Cracker al sesamo e feta'), 'carbs' => 20, 'impact' => 12, 'spread' => 1.2],
                    ['id' => 'torta_cioccolato', 'label' => __('Fetta di torta al cioccolato'), 'carbs' => 42, 'impact' => 30, 'spread' => 1.7],
                    ['id' => 'budino_riso', 'label' => __('Budino di riso e cannella'), 'carbs' => 27, 'impact' => 18, 'spread' => 1.3],
                    ['id' => 'granola_bar', 'label' => __('Barretta granola e frutti rossi'), 'carbs' => 25, 'impact' => 16, 'spread' => 1.3],
                    ['id' => 'mela_mandorle', 'label' => __('Mela con mandorle tostate'), 'carbs' => 21, 'impact' => 12, 'spread' => 1.2],
                    ['id' => 'pudding_vaniglia', 'label' => __('Pudding alla vaniglia'), 'carbs' => 30, 'impact' => 20, 'spread' => 1.4],
                    ['id' => 'gelato_proteico', 'label' => __('Gelato proteico in barretta'), 'carbs' => 23, 'impact' => 16, 'spread' => 1.3],
                    ['id' => 'cracker_farro', 'label' => __('Cracker di farro e hummus'), 'carbs' => 19, 'impact' => 12, 'spread' => 1.2],
                    ['id' => 'yogurt_cocco', 'label' => __('Yogurt al cocco e avena'), 'carbs' => 24, 'impact' => 16, 'spread' => 1.3],
                    ['id' => 'smoothie_ananas', 'label' => __('Smoothie ananas e zenzero'), 'carbs' => 26, 'impact' => 16, 'spread' => 1.3],
                    ['id' => 'insalata_frutta', 'label' => __('Insalata di frutta e yogurt'), 'carbs' => 22, 'impact' => 14, 'spread' => 1.3],
                    ['id' => 'cracker_riso', 'label' => __('Cracker di riso soffiato'), 'carbs' => 17, 'impact' => 10, 'spread' => 1.1],
                    ['id' => 'none', 'label' => __('Nessuno spuntino'), 'carbs' => 0, 'impact' => 0, 'spread' => 1],
                ],
            ],
        ];
    @endphp

    <div class="py-10">
        <div class="mx-auto max-w-6xl space-y-6 px-4 sm:px-6 lg:px-8">
            <div class="grid gap-6 xl:grid-cols-3">
                <div class="xl:col-span-2 grid gap-6 md:grid-cols-2">
                    <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-200 dark:bg-gray-800 dark:ring-gray-700">
                        <div class="flex items-center justify-between">
                            <div>
                                <h2 class="text-lg font-semibold text-gray-900 dark:text-gray-100">{{ __('Panoramica del glucosio') }}</h2>
                                <p class="text-xs text-gray-500 dark:text-gray-400">{{ __('Valori medi delle ultime settimane') }}</p>
                            </div>
                            <span class="inline-flex items-center rounded-full bg-sky-100 px-3 py-1 text-xs font-semibold text-sky-700 dark:bg-sky-900/50 dark:text-sky-200">
                                {{ __('Sensore') }}
                            </span>
                        </div>
                        <dl class="mt-6 grid grid-cols-1 gap-4 text-sm sm:grid-cols-2">
                            <div class="rounded-lg border border-gray-200 p-4 dark:border-gray-700">
                                <dt class="text-gray-500 dark:text-gray-400">{{ __('Media glucosio sensore') }}</dt>
                                <dd class="mt-1 text-2xl font-semibold text-gray-900 dark:text-gray-100">
                                    {{ $analytics['glucose_overview']['sensor_average'] }} <span class="text-base font-normal text-gray-500 dark:text-gray-400">mg/dL</span>
                                </dd>
                                <dd class="text-xs text-gray-500 dark:text-gray-400">{{ __('± :value mg/dL', ['value' => $analytics['glucose_overview']['sensor_std_dev']]) }}</dd>
                            </div>
                            <div class="rounded-lg border border-gray-200 p-4 dark:border-gray-700">
                                <dt class="text-gray-500 dark:text-gray-400">{{ __('GMI (Glucose Management Indicator)') }}</dt>
                                <dd class="mt-1 text-2xl font-semibold text-gray-900 dark:text-gray-100">
                                    {{ $analytics['glucose_overview']['gmi'] }}%
                                </dd>
                                <dd class="text-xs text-gray-500 dark:text-gray-400">{{ __('CV: :cv%', ['cv' => $analytics['glucose_overview']['cv']]) }}</dd>
                            </div>
                        </dl>
                    </div>

                    <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-200 dark:bg-gray-800 dark:ring-gray-700">
                        <h2 class="text-lg font-semibold text-gray-900 dark:text-gray-100">{{ __('Tempo in range') }}</h2>
                        <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">{{ __('Distribuzione percentuale delle glicemie') }}</p>
                        <div class="mt-6 rounded-2xl bg-slate-50/70 p-4 shadow-inner ring-1 ring-slate-200/60 dark:bg-gray-900/40 dark:ring-gray-700/50">
                            <div class="relative flex h-12 items-stretch overflow-hidden rounded-full bg-white/80 ring-1 ring-white/30 backdrop-blur-sm dark:bg-gray-800/70 dark:ring-gray-700/40">
                                @foreach($analytics['time_in_range'] as $key => $value)
                                    <div
                                        class="group relative flex items-center justify-center bg-gradient-to-r {{ $timeRangeGradients[$key] ?? 'from-slate-400 to-slate-500' }} transition-all duration-500"
                                        style="width: {{ max(6, $value) }}%;"
                                        title="{{ $timeRangeLabels[$key] }} · {{ $value }}%"
                                    >
                                        @if($value >= 12)
                                            <span class="px-3 text-[11px] font-semibold uppercase tracking-wide text-white drop-shadow">{{ $value }}%</span>
                                        @endif
                                        <span class="pointer-events-none absolute inset-x-0 bottom-1 px-2 text-[10px] font-medium text-white/80 opacity-0 transition-opacity duration-300 group-hover:opacity-100">
                                            {{ $timeRangeLabels[$key] }}
                                        </span>
                                    </div>
                                @endforeach
                            </div>
                            <div class="mt-2 flex items-center justify-between text-[11px] uppercase tracking-wide text-slate-500 dark:text-gray-400">
                                <span>{{ __('Più episodi ipoglicemici') }}</span>
                                <span>{{ __('Range ottimale') }}</span>
                                <span>{{ __('Più episodi iperglicemici') }}</span>
                            </div>
                        </div>
                        <ul class="mt-4 space-y-2 text-xs text-gray-600 dark:text-gray-300">
                            @foreach($analytics['time_in_range'] as $key => $value)
                                <li class="flex items-center gap-2">
                                    <span class="inline-flex h-3 w-3 flex-shrink-0 rounded-full {{ $timeRangeColors[$key] ?? 'bg-gray-400' }}"></span>
                                    <span class="flex-1">{{ $timeRangeLabels[$key] }}</span>
                                    <span class="font-semibold">{{ $value }}%</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-200 dark:bg-gray-800 dark:ring-gray-700">
                        <h2 class="text-lg font-semibold text-gray-900 dark:text-gray-100">{{ __('Insulina giornaliera') }}</h2>
                        <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">{{ __('Dose media nelle ultime 2 settimane') }}</p>
                        <dl class="mt-6 space-y-3 text-sm">
                            <div class="flex items-baseline justify-between rounded-lg border border-gray-200 p-4 dark:border-gray-700">
                                <dt class="text-gray-500 dark:text-gray-400">{{ __('Dose totale') }}</dt>
                                <dd class="text-2xl font-semibold text-gray-900 dark:text-gray-100">{{ $analytics['insulin']['total'] }} <span class="text-sm font-normal text-gray-500 dark:text-gray-400">U</span></dd>
                            </div>
                            <div class="flex items-baseline justify-between rounded-lg border border-gray-200 p-4 dark:border-gray-700">
                                <dt class="text-gray-500 dark:text-gray-400">{{ __('Bolo') }} ({{ $analytics['insulin']['bolus_share'] }}%)</dt>
                                <dd class="text-lg font-semibold text-gray-900 dark:text-gray-100">{{ $analytics['insulin']['bolus'] }} <span class="text-sm font-normal text-gray-500 dark:text-gray-400">U</span></dd>
                            </div>
                            <div class="flex items-baseline justify-between rounded-lg border border-gray-200 p-4 dark:border-gray-700">
                                <dt class="text-gray-500 dark:text-gray-400">{{ __('Basale') }}</dt>
                                <dd class="text-lg font-semibold text-gray-900 dark:text-gray-100">{{ $analytics['insulin']['basal'] }} <span class="text-sm font-normal text-gray-500 dark:text-gray-400">U</span></dd>
                            </div>
                            <div class="flex items-baseline justify-between rounded-lg border border-dashed border-sky-300/70 p-4 dark:border-sky-700/60">
                                <dt class="text-sky-600 dark:text-sky-300">{{ __('Correzione automatica') }}</dt>
                                <dd class="text-lg font-semibold text-sky-600 dark:text-sky-300">{{ $analytics['insulin']['auto_correction'] }} <span class="text-sm font-normal text-sky-500 dark:text-sky-400">U</span></dd>
                            </div>
                        </dl>
                    </div>

                    <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-200 dark:bg-gray-800 dark:ring-gray-700">
                        <h2 class="text-lg font-semibold text-gray-900 dark:text-gray-100">{{ __('Uso del dispositivo') }}</h2>
                        <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">{{ __('Stima delle ultime 2 settimane') }}</p>
                        <dl class="mt-6 space-y-3 text-sm">
                            <div class="flex items-baseline justify-between rounded-lg border border-gray-200 p-4 dark:border-gray-700">
                                <dt class="text-gray-500 dark:text-gray-400">{{ __('Guardian™ Sensor') }}</dt>
                                <dd class="text-lg font-semibold text-gray-900 dark:text-gray-100">{{ $analytics['device_usage']['sensor'] }}%</dd>
                            </div>
                            <div class="flex items-baseline justify-between rounded-lg border border-gray-200 p-4 dark:border-gray-700">
                                <dt class="text-gray-500 dark:text-gray-400">{{ __('SmartGuard™ attivo') }}</dt>
                                <dd class="text-lg font-semibold text-gray-900 dark:text-gray-100">{{ $analytics['device_usage']['smartguard'] }}%</dd>
                            </div>
                            <div class="flex items-baseline justify-between rounded-lg border border-gray-200 p-4 dark:border-gray-700">
                                <dt class="text-gray-500 dark:text-gray-400">{{ __('Sostituzione set') }}</dt>
                                <dd class="text-lg font-semibold text-gray-900 dark:text-gray-100">{{ $analytics['device_usage']['change_set_days'] }} {{ __('giorni') }}</dd>
                            </div>
                            <div class="flex items-baseline justify-between rounded-lg border border-gray-200 p-4 dark:border-gray-700">
                                <dt class="text-gray-500 dark:text-gray-400">{{ __('Sostituzione serbatoio') }}</dt>
                                <dd class="text-lg font-semibold text-gray-900 dark:text-gray-100">{{ $analytics['device_usage']['change_reservoir_days'] }} {{ __('giorni') }}</dd>
                            </div>
                        </dl>
                    </div>
                </div>

                <div class="flex flex-col gap-6">
                    <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-200 dark:bg-gray-800 dark:ring-gray-700">
                        <h2 class="text-lg font-semibold text-gray-900 dark:text-gray-100">{{ __('I tuoi dati') }}</h2>
                        <dl class="mt-4 space-y-3 text-sm">
                            <div class="flex justify-between">
                                <dt class="text-gray-500 dark:text-gray-400">{{ __('Sesso') }}</dt>
                                <dd class="font-medium text-gray-900 dark:text-gray-100">{{ $patient->gender ?? '–' }}</dd>
                            </div>
                            <div class="flex justify-between">
                                <dt class="text-gray-500 dark:text-gray-400">{{ __('Età') }}</dt>
                                <dd class="font-medium text-gray-900 dark:text-gray-100">{{ $patient->age ?? '–' }}</dd>
                            </div>
                            <div class="flex justify-between">
                                <dt class="text-gray-500 dark:text-gray-400">{{ __('Diagnosi') }}</dt>
                                <dd class="font-medium text-gray-900 dark:text-gray-100 text-right">{{ $patient->diagnosis ?? '–' }}</dd>
                            </div>
                            <div class="flex justify-between">
                                <dt class="text-gray-500 dark:text-gray-400">{{ __('Ultima visita') }}</dt>
                                <dd class="font-medium text-gray-900 dark:text-gray-100">
                                    {{ optional($patient->last_visit_at)->translatedFormat('d M Y') ?? '–' }}
                                </dd>
                            </div>
                            <div class="flex justify-between">
                                <dt class="text-gray-500 dark:text-gray-400">{{ __('BMI') }}</dt>
                                <dd class="font-medium text-gray-900 dark:text-gray-100">{{ $patient->bmi ? number_format($patient->bmi, 1) : '–' }}</dd>
                            </div>
                            <div class="flex justify-between">
                                <dt class="text-gray-500 dark:text-gray-400">{{ __('HbA1c') }}</dt>
                                <dd class="font-medium text-gray-900 dark:text-gray-100">{{ $patient->hba1c ? number_format($patient->hba1c, 1) . '%' : '–' }}</dd>
                            </div>
                        </dl>
                    </div>

                    <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-200 dark:bg-gray-800 dark:ring-gray-700">
                        <h2 class="text-lg font-semibold text-gray-900 dark:text-gray-100">{{ __('Impostazioni dispositivo') }}</h2>
                        <dl class="mt-4 space-y-3 text-sm">
                            <div class="flex justify-between">
                                <dt class="text-gray-500 dark:text-gray-400">{{ __('Target SmartGuard™') }}</dt>
                                <dd class="font-medium text-gray-900 dark:text-gray-100">{{ $analytics['device_settings']['target'] }} <span class="text-xs text-gray-500 dark:text-gray-400">mg/dL</span></dd>
                            </div>
                            <div class="flex justify-between">
                                <dt class="text-gray-500 dark:text-gray-400">{{ __('Insulina attiva') }}</dt>
                                <dd class="font-medium text-gray-900 dark:text-gray-100">{{ $analytics['device_settings']['active_insulin'] }} h</dd>
                            </div>
                            <div class="flex justify-between">
                                <dt class="text-gray-500 dark:text-gray-400">{{ __('Rapporto Ins/Carb') }}</dt>
                                <dd class="font-medium text-gray-900 dark:text-gray-100">{{ $analytics['device_settings']['carb_ratio'] }} g/U</dd>
                            </div>
                            <div class="flex justify-between">
                                <dt class="text-gray-500 dark:text-gray-400">{{ __('Sensibilità') }}</dt>
                                <dd class="font-medium text-gray-900 dark:text-gray-100">{{ $analytics['device_settings']['sensitivity'] }} mg/dL</dd>
                            </div>
                        </dl>
                    </div>
                </div>
            </div>

            <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-200 dark:bg-gray-800 dark:ring-gray-700">
                <div class="flex flex-col gap-2 md:flex-row md:items-start md:justify-between">
                    <div class="md:max-w-2xl">
                        <h2 class="text-lg font-semibold text-gray-900 dark:text-gray-100">{{ __('Pianificazione pasti e previsione') }}</h2>
                        <p class="text-xs text-gray-500 dark:text-gray-400">
                            {{ __('Scegli cosa mangerai nelle prossime ore per stimare l’andamento glicemico e le possibili correzioni del microinfusore.') }}
                        </p>
                    </div>
                </div>

                <form id="mealPlannerForm" class="mt-6 grid gap-4 md:grid-cols-2 lg:grid-cols-4">
                    @foreach($mealPlanner as $key => $config)
                        <div>
                            <label for="meal-{{ $key }}" class="block text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">
                                {{ $config['label'] }}
                            </label>
                            <select
                                id="meal-{{ $key }}"
                                name="meals[{{ $key }}]"
                                data-meal-key="{{ $key }}"
                                class="mt-2 w-full rounded-lg border-gray-200 bg-white py-2 text-sm text-gray-900 shadow-sm focus:border-sky-500 focus:ring-sky-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100"
                            >
                                @foreach($config['options'] as $option)
                                    <option value="{{ $option['id'] }}" @selected($option['id'] === $config['default'])>
                                        {{ $option['label'] }} @if($option['carbs'] > 0) — {{ $option['carbs'] }}g carbs @endif
                                    </option>
                                @endforeach
                            </select>

                            <div class="mt-3 rounded-lg border border-slate-200/80 bg-slate-50/70 p-3 text-xs text-slate-600 shadow-sm dark:border-gray-700 dark:bg-gray-900/40 dark:text-gray-300">
                                <div class="flex items-center justify-between">
                                    <span class="text-[0.65rem] font-semibold uppercase tracking-wide text-slate-500 dark:text-gray-400">
                                        {{ __('Combinazione personalizzata') }}
                                    </span>
                                    <button
                                        type="button"
                                        class="text-[0.65rem] font-semibold uppercase tracking-wide text-sky-600 transition hover:text-sky-700 dark:text-sky-300 dark:hover:text-sky-200"
                                        data-add-custom="{{ $key }}"
                                    >
                                        {{ __('Aggiungi') }}
                                    </button>
                                </div>
                                <div class="mt-2 space-y-2" data-custom-list="{{ $key }}">
                                    <div class="flex items-center gap-2 rounded-md border border-slate-200/70 bg-white/90 px-2 py-1.5 shadow-sm dark:border-gray-700 dark:bg-gray-950/70" data-custom-row>
                                        <input
                                            type="text"
                                            placeholder="{{ __('Alimento') }}"
                                            class="w-full bg-transparent text-xs text-gray-900 placeholder:text-slate-400 focus:outline-none dark:text-gray-100 dark:placeholder:text-gray-600"
                                            data-custom-label
                                        >
                                        <div class="flex items-center gap-1 rounded-md bg-slate-100 px-2 py-1 dark:bg-gray-900">
                                            <input
                                                type="number"
                                                min="0"
                                                step="1"
                                                placeholder="{{ __('Carb') }}"
                                                class="w-12 bg-transparent text-xs text-gray-900 placeholder:text-slate-400 focus:outline-none dark:text-gray-100 dark:placeholder:text-gray-600"
                                                data-custom-carb
                                            >
                                            <span class="text-[0.65rem] text-slate-400 dark:text-gray-500">g</span>
                                        </div>
                                        <button
                                            type="button"
                                            class="text-[0.65rem] font-semibold uppercase tracking-wide text-rose-500 transition hover:text-rose-600 dark:text-rose-300 dark:hover:text-rose-200"
                                            data-remove-custom
                                        >
                                            {{ __('Rimuovi') }}
                                        </button>
                                    </div>
                                </div>
                                <p class="mt-2 text-[0.7rem] text-slate-500 dark:text-gray-400">
                                    {{ __('Aggiungi alimenti e carboidrati extra per personalizzare la previsione.') }}
                                </p>
                            </div>
                        </div>
                    @endforeach
                </form>

                <div class="mt-6 grid gap-4 md:grid-cols-2">
                    <div class="rounded-lg border border-sky-200/70 bg-sky-50/60 p-4 text-sm text-sky-900 dark:border-sky-700/60 dark:bg-sky-900/30 dark:text-sky-100">
                        <h3 class="text-sm font-semibold uppercase tracking-wide">{{ __('Andamento previsto') }}</h3>
                        <p id="predictedGlucoseSummary" class="mt-2 text-xs text-sky-800 dark:text-sky-200">
                            {{ __('Seleziona i pasti per simulare la curva glicemica prevista.') }}
                        </p>
                        <dl class="mt-3 grid grid-cols-2 gap-2 text-xs">
                            <div>
                                <dt class="text-sky-700 dark:text-sky-300">{{ __('Carboidrati totali') }}</dt>
                                <dd id="plannedCarbs" class="font-semibold text-sky-900 dark:text-sky-100">0 g</dd>
                            </div>
                            <div>
                                <dt class="text-sky-700 dark:text-sky-300">{{ __('Picco stimato') }}</dt>
                                <dd id="predictedPeak" class="font-semibold text-sky-900 dark:text-sky-100">–</dd>
                            </div>
                            <div>
                                <dt class="text-sky-700 dark:text-sky-300">{{ __('Nadir stimato') }}</dt>
                                <dd id="predictedNadir" class="font-semibold text-sky-900 dark:text-sky-100">–</dd>
                            </div>
                            <div>
                                <dt class="text-sky-700 dark:text-sky-300">{{ __('Delta rispetto alla media') }}</dt>
                                <dd id="predictedDelta" class="font-semibold text-sky-900 dark:text-sky-100">–</dd>
                            </div>
                        </dl>
                    </div>
                    <div class="rounded-lg border border-amber-200/70 bg-amber-50/60 p-4 text-sm text-amber-900 dark:border-amber-700/60 dark:bg-amber-900/30 dark:text-amber-100">
                        <h3 class="text-sm font-semibold uppercase tracking-wide">{{ __('Correzioni SmartGuard™ stimate') }}</h3>
                        <ul id="predictedCorrectionsList" class="mt-2 space-y-1 text-xs">
                            <li>{{ __('Le raccomandazioni appariranno dopo aver selezionato i pasti.') }}</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-200 dark:bg-gray-800 dark:ring-gray-700">
                <div class="flex flex-col gap-2 md:flex-row md:items-center md:justify-between">
                    <div>
                        <h2 class="text-lg font-semibold text-gray-900 dark:text-gray-100">{{ __('Andamento glicemico giornaliero') }}</h2>
                        <p class="text-xs text-gray-500 dark:text-gray-400">{{ __('Percentili 5-95, 25-75, media oraria e curva prevista dai pasti selezionati') }}</p>
                    </div>
                    <div class="flex items-center gap-3 text-xs text-gray-500 dark:text-gray-400">
                        <div class="flex items-center gap-1">
                            <span class="inline-block h-2 w-6 rounded bg-sky-200"></span> 5-95°
                        </div>
                        <div class="flex items-center gap-1">
                            <span class="inline-block h-2 w-6 rounded bg-sky-400"></span> 25-75°
                        </div>
                        <div class="flex items-center gap-1">
                            <span class="inline-block h-2 w-6 rounded bg-indigo-600"></span> {{ __('Media') }}
                        </div>
                        <div class="flex items-center gap-1">
                            <span class="inline-block h-2 w-6 rounded bg-amber-500"></span> {{ __('Previsione pasti') }}
                        </div>
                    </div>
                </div>
                <div class="mt-6">
                    <canvas id="patientGlucoseTrendChart" class="h-80 w-full"></canvas>
                </div>
            </div>

            <div class="grid gap-6 lg:grid-cols-2">
                <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-200 dark:bg-gray-800 dark:ring-gray-700">
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-gray-100">{{ __('Episodi di ipoglicemia') }}</h2>
                    <p class="text-xs text-gray-500 dark:text-gray-400">{{ __('Numero di eventi pre e post prandiali') }}</p>
                    <div class="mt-4 divide-y divide-gray-200 text-sm dark:divide-gray-700">
                        @foreach($episodeLabels as $key => $meta)
                            <div class="flex items-center justify-between py-3">
                                <div>
                                    <p class="font-medium text-gray-900 dark:text-gray-100">{{ $meta['label'] }}</p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">{{ $meta['time'] }}</p>
                                </div>
                                <div class="flex items-center gap-6">
                                    <div class="text-right">
                                        <p class="text-[0.7rem] text-gray-500 dark:text-gray-400">{{ __('Pre-prandiale') }}</p>
                                        <p class="text-lg font-semibold text-sky-600 dark:text-sky-300">{{ $analytics['episodes']['hypoglycemia'][$key]['pre'] }}</p>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-[0.7rem] text-gray-500 dark:text-gray-400">{{ __('Post-prandiale') }}</p>
                                        <p class="text-lg font-semibold text-indigo-600 dark:text-indigo-300">{{ $analytics['episodes']['hypoglycemia'][$key]['post'] }}</p>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-200 dark:bg-gray-800 dark:ring-gray-700">
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-gray-100">{{ __('Episodi di iperglicemia') }}</h2>
                    <p class="text-xs text-gray-500 dark:text-gray-400">{{ __('Numero di eventi pre e post prandiali') }}</p>
                    <div class="mt-4 divide-y divide-gray-200 text-sm dark:divide-gray-700">
                        @foreach($episodeLabels as $key => $meta)
                            <div class="flex items-center justify-between py-3">
                                <div>
                                    <p class="font-medium text-gray-900 dark:text-gray-100">{{ $meta['label'] }}</p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">{{ $meta['time'] }}</p>
                                </div>
                                <div class="flex items-center gap-6">
                                    <div class="text-right">
                                        <p class="text-[0.7rem] text-gray-500 dark:text-gray-400">{{ __('Pre-prandiale') }}</p>
                                        <p class="text-lg font-semibold text-sky-600 dark:text-sky-300">{{ $analytics['episodes']['hyperglycemia'][$key]['pre'] }}</p>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-[0.7rem] text-gray-500 dark:text-gray-400">{{ __('Post-prandiale') }}</p>
                                        <p class="text-lg font-semibold text-indigo-600 dark:text-indigo-300">{{ $analytics['episodes']['hyperglycemia'][$key]['post'] }}</p>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.5/dist/chart.umd.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const ctx = document.getElementById('patientGlucoseTrendChart');
            if (!ctx) {
                return;
            }

            const chartData = @json($analytics['chart']);
            const mealPlanConfig = @json($mealPlanner);
            const deviceSettings = @json($analytics['device_settings']);

            const baseMedian = chartData.median.slice();
            const labels = chartData.labels;

            const chart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels,
                    datasets: [
                        {
                            label: '95° percentile',
                            data: chartData.p95,
                            borderColor: 'rgba(59, 130, 246, 0)',
                            backgroundColor: 'rgba(125, 211, 252, 0.18)',
                            pointRadius: 0,
                            tension: 0.35,
                            fill: false,
                            order: 0,
                        },
                        {
                            label: '5° percentile',
                            data: chartData.p05,
                            borderColor: 'rgba(59, 130, 246, 0)',
                            backgroundColor: 'rgba(125, 211, 252, 0.18)',
                            pointRadius: 0,
                            tension: 0.35,
                            fill: { target: 0 },
                            order: 0,
                        },
                        {
                            label: '75° percentile',
                            data: chartData.p75,
                            borderColor: 'rgba(59, 130, 246, 0)',
                            backgroundColor: 'rgba(59, 130, 246, 0.25)',
                            pointRadius: 0,
                            tension: 0.35,
                            fill: false,
                            order: 1,
                        },
                        {
                            label: '25° percentile',
                            data: chartData.p25,
                            borderColor: 'rgba(59, 130, 246, 0)',
                            backgroundColor: 'rgba(59, 130, 246, 0.25)',
                            pointRadius: 0,
                            tension: 0.35,
                            fill: { target: 2 },
                            order: 1,
                        },
                        {
                            label: '{{ __('Media') }}',
                            data: baseMedian,
                            borderColor: 'rgba(37, 99, 235, 1)',
                            backgroundColor: 'rgba(37, 99, 235, 0.05)',
                            pointRadius: 0,
                            borderWidth: 2.4,
                            tension: 0.35,
                            fill: false,
                            order: 3,
                        },
                        {
                            id: 'predicted-curve',
                            label: '{{ __('Curva prevista dai pasti') }}',
                            data: baseMedian.slice(),
                            borderColor: 'rgba(249, 115, 22, 0.95)',
                            backgroundColor: 'rgba(249, 115, 22, 0.08)',
                            pointRadius: 0,
                            borderWidth: 2.2,
                            tension: 0.35,
                            fill: false,
                            order: 4,
                        },
                    ],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    interaction: {
                        mode: 'index',
                        intersect: false,
                    },
                    plugins: {
                        legend: {
                            display: false,
                        },
                        tooltip: {
                            callbacks: {
                                label(context) {
                                    return `${context.dataset.label}: ${context.parsed.y} mg/dL`;
                                },
                            },
                        },
                    },
                    scales: {
                        y: {
                            suggestedMin: 40,
                            suggestedMax: 320,
                            title: {
                                display: true,
                                text: 'mg/dL',
                            },
                            grid: {
                                color: 'rgba(148, 163, 184, 0.2)',
                                drawBorder: false,
                            },
                        },
                        x: {
                            grid: {
                                display: false,
                            },
                        },
                    },
                },
            });

            const predictedDataset = chart.data.datasets.find((dataset) => dataset.id === 'predicted-curve');
            const mealForm = document.getElementById('mealPlannerForm');
            const mealSelects = mealForm ? mealForm.querySelectorAll('[data-meal-key]') : [];

            const summaryEl = document.getElementById('predictedGlucoseSummary');
            const plannedCarbsEl = document.getElementById('plannedCarbs');
            const predictedPeakEl = document.getElementById('predictedPeak');
            const predictedNadirEl = document.getElementById('predictedNadir');
            const predictedDeltaEl = document.getElementById('predictedDelta');
            const correctionsListEl = document.getElementById('predictedCorrectionsList');

            const targetGlucose = Number(deviceSettings?.target ?? 110);
            const insulinSensitivity = Number(deviceSettings?.sensitivity ?? 50);
            const carbRatio = Number(deviceSettings?.carb_ratio ?? 10);

            const baselineMax = Math.max(...baseMedian);
            const baselineMin = Math.min(...baseMedian);

            const circularDistance = (hourA, hourB) => {
                const diff = Math.abs(hourA - hourB);
                return Math.min(diff, 24 - diff);
            };

            const getMealImpactPerCarb = (mealKey) => {
                const config = mealPlanConfig[mealKey];
                if (!config) {
                    return 0.6;
                }
                const ratios = config.options
                    .filter((opt) => (opt.carbs ?? 0) > 0 && (opt.impact ?? 0) > 0)
                    .map((opt) => opt.impact / opt.carbs);
                if (!ratios.length) {
                    return 0.6;
                }
                const sum = ratios.reduce((total, value) => total + value, 0);
                return sum / ratios.length;
            };

            const getMealSpread = (mealKey) => {
                const config = mealPlanConfig[mealKey];
                if (!config) {
                    return 1.5;
                }
                const spreads = config.options
                    .map((opt) => opt.spread)
                    .filter((value) => Number.isFinite(value));
                if (!spreads.length) {
                    return 1.5;
                }
                const sum = spreads.reduce((total, value) => total + value, 0);
                return sum / spreads.length;
            };

            const getCustomCarbs = (mealKey) => {
                if (!mealForm) {
                    return 0;
                }
                const list = mealForm.querySelector(`[data-custom-list="${mealKey}"]`);
                if (!list) {
                    return 0;
                }
                let total = 0;
                list.querySelectorAll('[data-custom-carb]').forEach((input) => {
                    const value = Number(input.value);
                    if (Number.isFinite(value) && value > 0) {
                        total += value;
                    }
                });
                return total;
            };

            const buildCustomRow = () => {
                const row = document.createElement('div');
                row.className = 'flex items-center gap-2 rounded-md border border-slate-200/70 bg-white/90 px-2 py-1.5 shadow-sm dark:border-gray-700 dark:bg-gray-950/70';
                row.setAttribute('data-custom-row', '');
                row.innerHTML = `
                    <input
                        type="text"
                        placeholder="{{ __('Alimento') }}"
                        class="w-full bg-transparent text-xs text-gray-900 placeholder:text-slate-400 focus:outline-none dark:text-gray-100 dark:placeholder:text-gray-600"
                        data-custom-label
                    >
                    <div class="flex items-center gap-1 rounded-md bg-slate-100 px-2 py-1 dark:bg-gray-900">
                        <input
                            type="number"
                            min="0"
                            step="1"
                            placeholder="{{ __('Carb') }}"
                            class="w-12 bg-transparent text-xs text-gray-900 placeholder:text-slate-400 focus:outline-none dark:text-gray-100 dark:placeholder:text-gray-600"
                            data-custom-carb
                        >
                        <span class="text-[0.65rem] text-slate-400 dark:text-gray-500">g</span>
                    </div>
                    <button
                        type="button"
                        class="text-[0.65rem] font-semibold uppercase tracking-wide text-rose-500 transition hover:text-rose-600 dark:text-rose-300 dark:hover:text-rose-200"
                        data-remove-custom
                    >
                        {{ __('Rimuovi') }}
                    </button>
                `;
                return row;
            };

            const findOption = (mealKey, optionId) => {
                const config = mealPlanConfig[mealKey];
                if (!config) {
                    return null;
                }
                return config.options.find((opt) => opt.id === optionId) ?? null;
            };

            const formatMgdl = (value) => `${Math.round(value)} mg/dL`;

            const updateForecast = () => {
                if (!predictedDataset) {
                    return;
                }

                let totalCarbs = 0;
                let totalImpact = 0;
                const predicted = baseMedian.slice();
                let peakMealLabel = null;
                const customMealLabel = '{{ __('Combinazione personalizzata') }}';

                mealSelects.forEach((select) => {
                    const mealKey = select.getAttribute('data-meal-key');
                    const option = findOption(mealKey, select.value);
                    if (!option) {
                        return;
                    }

                    const customCarbs = getCustomCarbs(mealKey);
                    const baseCarbs = option.carbs ?? 0;
                    const baseImpact = option.impact ?? 0;
                    const impactPerCarb = baseCarbs > 0 ? baseImpact / baseCarbs : getMealImpactPerCarb(mealKey);
                    const customImpact = customCarbs * impactPerCarb;

                    totalCarbs += baseCarbs + customCarbs;
                    totalImpact += baseImpact + customImpact;

                    const combinedImpact = baseImpact + customImpact;
                    if (combinedImpact <= 0) {
                        return;
                    }

                    const mealConfig = mealPlanConfig[mealKey];
                    const centerHour = mealConfig.hour;
                    const spread = option.spread ?? getMealSpread(mealKey);
                    let mealLabel = option.label;
                    if ((option.id === 'none' || baseCarbs === 0) && customCarbs > 0) {
                        mealLabel = customMealLabel;
                    } else if (customCarbs > 0) {
                        mealLabel = `${option.label} + ${Math.round(customCarbs)}g`;
                    }

                    for (let hour = 0; hour < predicted.length; hour += 1) {
                        const distance = circularDistance(hour, centerHour);
                        const effect = combinedImpact * Math.exp(-0.5 * Math.pow(distance / spread, 2));
                        predicted[hour] += effect;

                        if (!peakMealLabel || effect > peakMealLabel.effect) {
                            peakMealLabel = {
                                label: `${mealConfig.label} · ${mealLabel}`,
                                hourIndex: hour,
                                effect,
                            };
                        }
                    }
                });

                predictedDataset.data = predicted;
                chart.update('none');

                plannedCarbsEl.textContent = `${Math.round(totalCarbs)} g`;
                const maxPredicted = Math.max(...predicted);
                const minPredicted = Math.min(...predicted);
                predictedPeakEl.textContent = formatMgdl(maxPredicted);
                predictedNadirEl.textContent = formatMgdl(minPredicted);

                const deltaPeak = maxPredicted - baselineMax;
                predictedDeltaEl.textContent = `${deltaPeak >= 0 ? '+' : ''}${deltaPeak.toFixed(1)} mg/dL`;

                if (totalImpact <= 0) {
                    summaryEl.textContent = '{{ __('Nessun pasto selezionato modifica in modo significativo la curva. Aggiungi carboidrati per vedere la previsione.') }}';
                } else if (peakMealLabel) {
                    const peakHourLabel = labels[peakMealLabel.hourIndex] ?? '';
                    summaryEl.textContent = '{{ __('Il picco principale è previsto attorno alle :hour dopo :meal.', ['hour' => ':hour', 'meal' => ':meal']) }}'
                        .replace(':hour', peakHourLabel)
                        .replace(':meal', peakMealLabel.label);
                }

                correctionsListEl.innerHTML = '';

                const addCorrection = (text) => {
                    const li = document.createElement('li');
                    li.textContent = text;
                    correctionsListEl.appendChild(li);
                };

                if (totalCarbs > 0) {
                    const mealBolus = totalCarbs / (carbRatio || 10);
                    addCorrection(`{{ __('Bolo pasto stimato') }}: ${mealBolus.toFixed(1)} U ({{ __('rapporto') }} ${carbRatio}:1)`);
                } else {
                    addCorrection('{{ __('Nessun bolo pasto necessario per ora.') }}');
                }

                if (maxPredicted > targetGlucose + 20) {
                    const correction = (maxPredicted - (targetGlucose + 20)) / (insulinSensitivity || 50);
                    if (correction > 0.1) {
                        addCorrection(`{{ __('Correzione automatica stimata') }}: ${correction.toFixed(1)} U ({{ __('target') }} ${targetGlucose} mg/dL)`);
                    } else {
                        addCorrection('{{ __('Piccolo superamento del target: la SmartGuard™ potrebbe monitorare senza intervenire.') }}');
                    }
                } else {
                    addCorrection('{{ __('La curva prevista rimane nel range target: nessuna correzione aggiuntiva prevista.') }}');
                }

                if (minPredicted < 75) {
                    addCorrection('{{ __('Attenzione: possibile ipoglicemia. Considera uno snack di sicurezza o riduci il bolo.') }}');
                } else if (minPredicted < baselineMin - 10) {
                    addCorrection('{{ __('La curva prevista scende più del solito: monitora le glicemie nelle ore successive.') }}');
                }
            };

            mealSelects.forEach((select) => {
                select.addEventListener('change', updateForecast);
            });

            if (mealForm) {
                mealForm.addEventListener('click', (event) => {
                    const addButton = event.target.closest('[data-add-custom]');
                    if (addButton) {
                        const mealKey = addButton.getAttribute('data-add-custom');
                        const list = mealForm.querySelector(`[data-custom-list="${mealKey}"]`);
                        if (list) {
                            list.appendChild(buildCustomRow());
                            updateForecast();
                        }
                        return;
                    }

                    const removeButton = event.target.closest('[data-remove-custom]');
                    if (removeButton) {
                        const row = removeButton.closest('[data-custom-row]');
                        if (row) {
                            row.remove();
                            updateForecast();
                        }
                    }
                });

                mealForm.addEventListener('input', (event) => {
                    if (event.target.matches('[data-custom-carb]')) {
                        updateForecast();
                    }
                });
            }

            updateForecast();
        });
    </script>
</x-patient-layout>
