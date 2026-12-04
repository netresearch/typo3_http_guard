<?php

/**
 * SPDX-License-Identifier: GPL-2.0-or-later
 * SPDX-FileCopyrightText: Lufox Digital GmbH
 */
$EM_CONF[$_EXTKEY] = [
    'title' => 'HTTP Guard',
    'description' => 'Controlled outbound HTTP protection for qualified TYPO3 client combinations - by Lufox',
    'category' => 'services',
    'state' => 'alpha',
    'version' => '0.1.4',
    'autoload' => [
        'psr-4' => [
            'Netresearch\NrHttpGuard\\' => 'Classes/',
            'Netresearch\HttpGuard\\' => 'Classes/HttpGuard/',
        ],
    ],
    'constraints' => [
        'depends' => ['typo3' => '13.4.12-14.3.99', 'php' => '8.2.0-8.99.99'],
        'conflicts' => [],
        'suggests' => [],
    ],
    'author' => 'Lufox Digital GmbH',
    'author_email' => 'typo3@lufox.de',
    'author_company' => 'Lufox Digital GmbH',
];
