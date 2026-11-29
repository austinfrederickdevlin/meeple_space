<?php

function ambilMenu() {
    return [
        'food' => [
            ['Chicken Katsu', 25000, 'chickenkatsu.jpg'],
            ['Rice With Anchovies', 20000, 'nasiikanteri.jpg'],
            ['Spaghetti Bolognese', 28000, 'pastabolognese.jpg'],
            ['Spaghetti Carbonara', 28000, 'pastacarbonara.jpg'],
            ['Chicken Rice Teriyaki', 25000, 'chickenkatsuteriyaki.jpg'],
            ['Indomie Goreng', 15000, 'miegoreng.jpg'],
            ['Indomie Kaldu', 15000, 'miekaldu.jpg'],
            ['Indomie Rendang', 17000, 'mierendang.jpg'],
            ['Indomie Soto', 15000, 'miesoto.jpg'],
        ],
        'drink' => [
            ['Matcha', 20000, 'matcha.jpg'],
            ['Orange Juice', 15000, 'orangejuice.jpg'],
            ['Americano Ice', 18000, 'americano.jpg'],
            ['Blue Lagoon', 18000, 'bluelagoon.jpg'],
            ['Strawberry Milk Shake', 20000, 'strawberrymilkshake.jpg'],
            ['Ice Coffee', 18000, 'icecoffee.jpg'],
            ['Cookies&Cream Milkshake', 22000, 'cookiescream.jpg'],
            ['Coke Cola', 10000, 'cola.jpg'],
            ['Mango Milkshake', 20000, 'mangomilkshake.jpg'],
        ],
        'snack' => [
            ['Onigiri', 12000, 'onigiri.jpg'],
            ['Caramel Pudding', 12000, 'puding.jpg'],
            ['French Fries', 15000, 'frenchfries.jpg'],
            ['Chicken Nuggets', 18000, 'nugget.jpg'],
            ['Brownies Mini', 12000, 'brownies.jpg'],
            ['Churros', 15000, 'churros.jpg'],
            ['Donuts', 10000, 'donut.jpg'],
            ['Chicken Sticks', 15000, 'chickenstick.jpg'],
            ['Cookies', 10000, 'cookies.jpg'],
        ],
    ];
}

function rupiah($angka) {
    return 'Rp. ' . number_format($angka, 0, ',', '.');
}