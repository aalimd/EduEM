<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
/**
 * Course Content Manager
 * Manages course content structure and templates
 */

class CourseContentManager {

    /**
     * Get course content by directory name
     */
    public static function getCourseContent($directoryName, $courseId = null) {
        $content = [];

        switch ($directoryName) {
            case 'MV':
                $content = self::getMVContent($courseId);
                break;
            // Add other courses here as needed
            default:
                $content = self::getDefaultContent($courseId);
        }

        return $content;
    }

    /**
     * Get Mechanical Ventilation course content
     */
    private static function getMVContent($courseId) {
        return [
            'title' => 'Essential Mechanical Ventilation',
            'subtitle' => 'A Core Concepts Guide for Emergency Medicine | 2025 Update',
            'type' => 'presentation',
            'slides' => [
                1 => [
                    'title' => 'Essential Mechanical Ventilation',
                    'subtitle' => 'A Core Concepts Guide for Emergency Medicine | 2025 Update',
                    'content' => [
                        'section_title' => 'Beyond the Tube',
                        'description' => 'Initiating ventilatory support is a life-saving intervention, but it\'s only the beginning. Understanding the fundamentals of non-invasive and invasive ventilation is crucial to prevent iatrogenic harm and support patient recovery.',
                        'features' => [
                            [
                                'icon' => 'fas fa-shield-alt',
                                'icon_color' => 'text-green-500',
                                'title' => 'Lung Protection',
                                'description' => 'The primary goal is to support oxygenation and ventilation while minimizing ventilator-induced lung injury (VILI).'
                            ],
                            [
                                'icon' => 'fas fa-user-md',
                                'icon_color' => 'text-blue-500',
                                'title' => 'Patient-Ventilator Synchrony',
                                'description' => 'A poorly set ventilator can cause significant patient distress and harm. Tailoring the settings is key.'
                            ]
                        ],
                        'action' => 'Start Learning'
                    ]
                ],
                2 => [
                    'title' => 'Indications: Who Needs Support?',
                    'subtitle' => 'Choosing Between Non-Invasive (NIV) and Invasive (IMV) Ventilation',
                    'content' => [
                        'section_title' => 'The Right Tool for the Job',
                        'instruction' => 'Click on each category for key indications.',
                        'features' => [
                            [
                                'icon' => 'fas fa-mask',
                                'icon_color' => 'text-blue-500',
                                'title' => 'Non-Invasive Ventilation',
                                'subtitle' => 'CPAP / BiPAP',
                                'action' => 'showDetails(\'niv\')'
                            ],
                            [
                                'icon' => 'fas fa-procedures',
                                'icon_color' => 'text-red-500',
                                'title' => 'Invasive Mechanical Ventilation',
                                'subtitle' => 'Endotracheal Tube',
                                'action' => 'showDetails(\'imv\')'
                            ]
                        ]
                    ]
                ],
                3 => [
                    'title' => 'Core Physiology',
                    'subtitle' => 'The "Why" Behind the Settings',
                    'content' => [
                        'columns' => [
                            [
                                'title' => 'Oxygenation vs. Ventilation',
                                'description' => 'These are two distinct goals that are controlled by different ventilator settings.',
                                'items' => [
                                    [
                                        'title' => 'Oxygenation',
                                        'description' => 'The process of getting oxygen into the blood. Primarily managed by:',
                                        'subitems' => ['FiO₂ (Fraction of Inspired Oxygen)', 'PEEP (Positive End-Expiratory Pressure)']
                                    ],
                                    [
                                        'title' => 'Ventilation',
                                        'description' => 'The process of removing carbon dioxide (CO₂) from the blood. Primarily managed by:',
                                        'subitems' => ['Respiratory Rate (RR)', 'Tidal Volume (Vₜ)']
                                    ]
                                ]
                            ],
                            [
                                'title' => 'Lung Mechanics',
                                'description' => 'Understanding how easily air moves in and out is key to diagnosing problems.',
                                'items' => [
                                    [
                                        'title' => 'Compliance',
                                        'description' => 'The stretchiness of the lungs and chest wall.',
                                        'subitems' => [
                                            'Low Compliance (Stiff Lungs): Seen in ARDS, pneumonia, pulmonary edema. Requires more pressure to deliver volume.',
                                            'High Compliance (Floppy Lungs): Seen in emphysema.'
                                        ]
                                    ],
                                    [
                                        'title' => 'Resistance',
                                        'description' => 'Opposition to airflow in the airways.',
                                        'subitems' => ['High Resistance: Seen in asthma/COPD (bronchospasm), a kinked ETT, or a mucus plug.']
                                    ]
                                ]
                            ]
                        ],
                        'highlight' => [
                            'icon' => 'fas fa-lightbulb',
                            'title' => 'Clinical Pearl',
                            'content' => 'Separating oxygenation from ventilation helps you troubleshoot hypoxia and hypercarbia methodically. If the SpO₂ is low, think FiO₂/PEEP. If the ETCO₂ is high, think RR/Vₜ.'
                        ]
                    ]
                ],
                4 => [
                    'title' => 'Non-Invasive Ventilation (NIV)',
                    'subtitle' => 'CPAP vs. BiPAP',
                    'content' => [
                        'section_title' => 'The Right Tool for the Job',
                        'features' => [
                            [
                                'icon' => 'fas fa-water',
                                'icon_color' => 'text-blue-500',
                                'title' => 'CPAP',
                                'subtitle' => 'For Oxygenation Failure',
                                'action' => 'showNivDetails(\'cpap\')'
                            ],
                            [
                                'icon' => 'fas fa-wind',
                                'icon_color' => 'text-green-500',
                                'title' => 'BiPAP',
                                'subtitle' => 'For Ventilatory Failure',
                                'action' => 'showNivDetails(\'bipap\')'
                            ]
                        ],
                        'warning' => [
                            'icon' => 'fas fa-exclamation-triangle',
                            'title' => 'NIV Contraindications',
                            'content' => 'Do NOT use NIV if the patient is apneic, unable to protect their airway (AMS), has facial trauma, is vomiting, or is hemodynamically unstable. These patients require intubation.'
                        ]
                    ]
                ],
                5 => [
                    'title' => 'Initial Invasive Ventilator Settings',
                    'subtitle' => 'A Lung-Protective Strategy First',
                    'content' => [
                        'section_title' => 'Click Each Parameter to Learn More',
                        'description' => 'Always begin with lung-protective settings based on ARDSnet principles, then adjust based on the patient\'s specific pathophysiology and blood gas results. Calculate settings based on <strong>Ideal Body Weight (IBW)</strong>, not actual weight.',
                        'parameters' => [
                            [
                                'icon' => 'fas fa-sliders-h',
                                'icon_color' => 'text-gray-500',
                                'title' => 'Mode',
                                'subtitle' => 'AC/VC',
                                'action' => 'showVentDetails(\'mode\')'
                            ],
                            [
                                'icon' => 'fas fa-lungs',
                                'icon_color' => 'text-green-500',
                                'title' => 'Tidal Volume (Vₜ)',
                                'subtitle' => '6-8 mL/kg IBW',
                                'action' => 'showVentDetails(\'vt\')'
                            ],
                            [
                                'icon' => 'fas fa-tachometer-alt',
                                'icon_color' => 'text-yellow-500',
                                'title' => 'Resp. Rate (RR)',
                                'subtitle' => '14-18 bpm',
                                'action' => 'showVentDetails(\'rr\')'
                            ],
                            [
                                'icon' => 'fas fa-compress-arrows-alt',
                                'icon_color' => 'text-purple-500',
                                'title' => 'PEEP',
                                'subtitle' => '5 cm H₂O',
                                'action' => 'showVentDetails(\'peep\')'
                            ],
                            [
                                'icon' => 'fas fa-percentage',
                                'icon_color' => 'text-red-500',
                                'title' => 'FiO₂',
                                'subtitle' => 'Start 100%',
                                'action' => 'showVentDetails(\'fio2\')'
                            ]
                        ]
                    ]
                ],
                6 => [
                    'title' => 'Troubleshooting Ventilator Alarms',
                    'subtitle' => 'The D.O.P.E. Mnemonic',
                    'content' => [
                        'section_title' => 'Don\'t Panic, Use a System',
                        'description' => 'When an alarm sounds, <strong>first look at the patient</strong>. If they are in distress, disconnect them from the ventilator and begin bag-valve-mask ventilation with 100% O₂ while you troubleshoot.',
                        'alarms' => [
                            [
                                'icon' => 'fas fa-arrow-up',
                                'icon_color' => 'text-red-500',
                                'title' => 'High-Pressure Alarm',
                                'subtitle' => 'Think Obstruction',
                                'action' => 'showAlarmDetails(\'high\')'
                            ],
                            [
                                'icon' => 'fas fa-arrow-down',
                                'icon_color' => 'text-blue-500',
                                'title' => 'Low-Pressure Alarm',
                                'subtitle' => 'Think Leak',
                                'action' => 'showAlarmDetails(\'low\')'
                            ]
                        ]
                    ]
                ],
                7 => [
                    'title' => 'Ventilation in Special Populations',
                    'subtitle' => 'Adjusting for Pathophysiology',
                    'content' => [
                        'section_title' => 'Tailoring Your Approach',
                        'populations' => [
                            [
                                'icon' => 'fas fa-lungs-virus',
                                'icon_color' => 'text-yellow-500',
                                'title' => 'Obstructive Disease',
                                'subtitle' => 'Asthma / COPD',
                                'action' => 'showSpecialDetails(\'obstructive\')'
                            ],
                            [
                                'icon' => 'fas fa-shield-virus',
                                'icon_color' => 'text-purple-500',
                                'title' => 'ARDS',
                                'subtitle' => 'Acute Respiratory Distress',
                                'action' => 'showSpecialDetails(\'ards\')'
                            ]
                        ]
                    ]
                ],
                8 => [
                    'title' => 'Summary',
                    'subtitle' => 'Key Takeaways',
                    'content' => [
                        'section_title' => 'Ventilation Checklist',
                        'checklists' => [
                            [
                                'bg_color' => 'bg-green-50',
                                'text_color' => 'text-green-800',
                                'icon' => 'fas fa-check-circle',
                                'title' => 'Core Principles',
                                'items' => [
                                    'Choose the Right Tool: Use NIV for cooperative patients with CPE/COPD.',
                                    'Start Safe: Always begin with lung-protective settings (low Vₜ).',
                                    'Use Ideal Body Weight: Ventilator settings are based on IBW, not actual weight.',
                                    'Troubleshoot Systematically: Use DOPE for alarms and always assess the patient first.'
                                ]
                            ],
                            [
                                'bg_color' => 'bg-blue-50',
                                'text_color' => 'text-blue-800',
                                'icon' => 'fas fa-bolt',
                                'title' => 'Critical Actions',
                                'items' => [
                                    'Wean FiO₂ Early: Avoid oxygen toxicity by titrating to SpO₂ >92%.',
                                    'Get a Blood Gas: Obtain an ABG/VBG within 30 minutes to guide adjustments.',
                                    'Prevent Auto-PEEP: In obstructive disease, allow for full exhalation (low RR, long E-time).',
                                    'Monitor Plateau Pressures: In ARDS, keep P<sub>plat</sub> < 30 to minimize VILI.'
                                ]
                            ]
                        ]
                    ]
                ],
                9 => [
                    'title' => 'Quick Quiz',
                    'subtitle' => 'Test Your Knowledge',
                    'content' => [
                        'type' => 'quiz'
                    ]
                ],
                10 => [
                    'title' => 'References',
                    'subtitle' => 'Evidence-Based Practice',
                    'content' => [
                        'section_title' => 'Key Guidelines and Studies',
                        'references' => [
                            [
                                'bg_color' => 'bg-blue-50',
                                'text_color' => 'text-blue-800',
                                'title' => 'ARDSNet Protocol',
                                'description' => 'The landmark study establishing low tidal volume ventilation as the standard of care for ARDS.'
                            ],
                            [
                                'bg_color' => 'bg-green-50',
                                'text_color' => 'text-green-800',
                                'title' => '3-D Trial (2000)',
                                'description' => 'Demonstrated the efficacy of NIV (BiPAP) in reducing the need for intubation in patients with COPD exacerbation.'
                            ],
                            [
                                'bg_color' => 'bg-red-50',
                                'text_color' => 'text-red-800',
                                'title' => 'REBEL EM & EMCrit',
                                'description' => 'Leading online resources for evidence-based emergency medicine and critical care education.'
                            ]
                        ],
                        'disclaimer' => 'This presentation is for educational purposes only.'
                    ]
                ]
            ],
            'quiz' => [
                [
                    'question' => 'For a patient with a severe COPD exacerbation causing hypercapnic respiratory failure, which form of NIV is generally preferred?',
                    'options' => ['CPAP', 'High-Flow Nasal Cannula', 'BiPAP', 'Helmet CPAP'],
                    'correct' => 2,
                    'explanation' => 'Correct. BiPAP is preferred for COPD because the inspiratory pressure support (IPAP) helps reduce the work of breathing and augment tidal volume, which is essential for clearing CO₂. EPAP (like CPAP) helps with oxygenation.'
                ],
                [
                    'question' => 'When setting up a ventilator for a newly intubated patient with suspected ARDS, what is a safe starting tidal volume?',
                    'options' => ['10 mL/kg IBW', '8 mL/kg IBW', '6 mL/kg IBW', '4 mL/kg IBW'],
                    'correct' => 2,
                    'explanation' => 'Correct. Starting with a low tidal volume (6 mL/kg of Ideal Body Weight) is the cornerstone of lung-protective ventilation to prevent VILI, as established by the landmark ARDSNet ARMA trial. Some protocols even start at 4 mL/kg for severe ARDS.'
                ],
                [
                    'question' => 'You are called to a ventilated patient whose high-pressure alarm is sounding. The patient appears distressed. What is your immediate first action?',
                    'options' => ['Order a stat chest X-ray', 'Suction the endotracheal tube', 'Disconnect the patient and begin bag-valve-mask ventilation', 'Increase the sedation'],
                    'correct' => 2,
                    'explanation' => 'Correct. Patient safety is paramount. If the patient is unstable or in distress, immediately disconnect them from the ventilator and manually ventilate them with a BVM on 100% O₂. This ensures they are being oxygenated while you systematically troubleshoot the cause using the D.O.P.E. mnemonic.'
                ],
                [
                    'question' => 'What is the primary goal and key ventilator adjustment when managing a patient with a severe asthma exacerbation?',
                    'options' => ['Normalize the PaCO₂ quickly by increasing the rate', 'Prevent auto-PEEP by maximizing expiratory time', 'Use high levels of PEEP to recruit alveoli', 'Achieve a high tidal volume to overcome resistance'],
                    'correct' => 1,
                    'explanation' => 'Correct. In severe obstructive lung disease, the main danger is dynamic hyperinflation, or auto-PEEP (breath stacking), from incomplete exhalation. The key intervention is to allow as much time as possible for exhalation by using a low respiratory rate (8-12 bpm) and a long I:E ratio (1:4 or 1:5).'
                ]
            ]
        ];
    }

    /**
     * Get default content structure
     */
    private static function getDefaultContent($courseId) {
        return [
            'title' => 'Course',
            'subtitle' => 'Educational Content',
            'type' => 'basic',
            'slides' => []
        ];
    }

    /**
     * Render course content as HTML
     */
    public static function renderCourse($courseData, $courseId) {
        $html = '';

        if ($courseData['type'] === 'presentation') {
            $html = self::renderPresentationCourse($courseData, $courseId);
        } else {
            $html = self::renderBasicCourse($courseData, $courseId);
        }

        return $html;
    }

    /**
     * Render presentation-style course
     */
    private static function renderPresentationCourse($courseData, $courseId) {
        $html = '<div class="progress-bar"><div class="progress-fill"></div></div>';

        if (!isset($courseData['slides']) || !is_array($courseData['slides'])) {
            $html .= '<div class="text-center py-8"><p>No slides available for this course.</p></div>';
            return $html;
        }

        $totalSlides = count($courseData['slides']);

        foreach ($courseData['slides'] as $slideId => $slide) {
            $html .= self::renderSlide($slide, $slideId, $courseId, $totalSlides);
        }

        // Add navigation elements
        $html .= self::renderNavigationElements($courseId);

        return $html;
    }

    /**
     * Render individual slide
     */
    private static function renderSlide($slide, $slideId, $courseId, $totalSlides) {
        if (!is_array($slide)) {
            return '<div class="slide" id="slide' . $slideId . '"><div class="container"><div class="content"><p>Invalid slide data</p></div></div></div>';
        }

        $activeClass = $slideId === 1 ? 'active' : '';
        $html = "<div class=\"slide {$activeClass}\" id=\"slide{$slideId}\">";
        $html .= '<div class="container">';

        // Header
        $html .= '<div class="header">';
        $html .= '<h1>' . htmlspecialchars($slide['title'] ?? 'Untitled Slide', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</h1>';
        if (isset($slide['subtitle'])) {
            $html .= '<p>' . htmlspecialchars($slide['subtitle'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</p>';
        }
        $html .= '</div>';

        // Content
        $html .= '<div class="content">';
        $html .= self::renderSlideContent($slide['content'] ?? [], $slideId, $courseId);
        $html .= '</div>';

        $html .= '</div></div>';
        return $html;
    }

    /**
     * Render slide content based on type
     */
    private static function renderSlideContent($content, $slideId, $courseId) {
        $html = '';

        if (isset($content['section_title'])) {
            $html .= '<h2 class="section-title">' . htmlspecialchars($content['section_title'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</h2>';
        }

        if (isset($content['description'])) {
            $html .= '<p class="text-lg text-gray-600 mb-6">' . $content['description'] . '</p>';
        }

        if (isset($content['instruction'])) {
            $html .= '<div class="text-center mb-6 text-gray-600 italic bg-gray-100 p-3 rounded-lg">';
            $html .= '<i class="fas fa-hand-pointer mr-2"></i>' . htmlspecialchars($content['instruction'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
            $html .= '</div>';
        }

        // Features/Cards
        if (isset($content['features'])) {
            $html .= '<div class="icon-container">';
            foreach ($content['features'] as $feature) {
                $action = isset($feature['action']) ? 'onclick="' . $feature['action'] . '"' : '';
                $html .= '<div class="icon-card" ' . $action . '>';
                $html .= '<i class="' . $feature['icon'] . ' ' . ($feature['icon_color'] ?? '') . '"></i>';
                $html .= '<h3 class="font-bold text-xl mb-2">' . htmlspecialchars($feature['title'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</h3>';
                if (isset($feature['subtitle'])) {
                    $html .= '<p>' . htmlspecialchars($feature['subtitle'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</p>';
                } else {
                    $html .= '<p>' . htmlspecialchars($feature['description'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</p>';
                }
                $html .= '</div>';
            }
            $html .= '</div>';
        }

        // Parameters (for ventilator settings)
        if (isset($content['parameters'])) {
            $html .= '<div class="icon-container">';
            foreach ($content['parameters'] as $param) {
                $action = isset($param['action']) ? 'onclick="' . $param['action'] . '"' : '';
                $html .= '<div class="icon-card" ' . $action . '>';
                $html .= '<i class="' . $param['icon'] . ' ' . ($param['icon_color'] ?? '') . '"></i>';
                $html .= '<h3 class="font-bold text-xl">' . htmlspecialchars($param['title'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</h3>';
                $html .= '<p>' . htmlspecialchars($param['subtitle'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</p>';
                $html .= '</div>';
            }
            $html .= '</div>';
        }

        // Alarms
        if (isset($content['alarms'])) {
            $html .= '<div class="icon-container">';
            foreach ($content['alarms'] as $alarm) {
                $action = isset($alarm['action']) ? 'onclick="' . $alarm['action'] . '"' : '';
                $html .= '<div class="icon-card" ' . $action . '>';
                $html .= '<i class="' . $alarm['icon'] . ' ' . ($alarm['icon_color'] ?? '') . '"></i>';
                $html .= '<h3 class="font-bold text-xl">' . htmlspecialchars($alarm['title'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</h3>';
                $html .= '<p>' . htmlspecialchars($alarm['subtitle'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</p>';
                $html .= '</div>';
            }
            $html .= '</div>';
        }

        // Populations
        if (isset($content['populations'])) {
            $html .= '<div class="icon-container">';
            foreach ($content['populations'] as $population) {
                $action = isset($population['action']) ? 'onclick="' . $population['action'] . '"' : '';
                $html .= '<div class="icon-card" ' . $action . '>';
                $html .= '<i class="' . $population['icon'] . ' ' . ($population['icon_color'] ?? '') . '"></i>';
                $html .= '<h3 class="font-bold text-xl">' . htmlspecialchars($population['title'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</h3>';
                $html .= '<p>' . htmlspecialchars($population['subtitle'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</p>';
                $html .= '</div>';
            }
            $html .= '</div>';
        }

        // Columns layout
        if (isset($content['columns'])) {
            $html .= '<div class="grid grid-cols-1 md:grid-cols-2 gap-8">';
            foreach ($content['columns'] as $column) {
                $html .= '<div>';
                $html .= '<h2 class="section-title">' . htmlspecialchars($column['title'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</h2>';
                $html .= '<p class="mb-4">' . $column['description'] . '</p>';

                if (isset($column['items'])) {
                    $html .= '<ul class="list-disc pl-5 space-y-2">';
                    foreach ($column['items'] as $item) {
                        $html .= '<li><strong>' . htmlspecialchars($item['title'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . ':</strong> ' . $item['description'];
                        if (isset($item['subitems'])) {
                            $html .= '<ul class="list-decimal pl-6 mt-1">';
                            foreach ($item['subitems'] as $subitem) {
                                $html .= '<li>' . htmlspecialchars($subitem, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</li>';
                            }
                            $html .= '</ul>';
                        }
                        $html .= '</li>';
                    }
                    $html .= '</ul>';
                }
                $html .= '</div>';
            }
            $html .= '</div>';
        }

        // Checklists
        if (isset($content['checklists'])) {
            $html .= '<div class="grid grid-cols-1 md:grid-cols-2 gap-6">';
            foreach ($content['checklists'] as $checklist) {
                $html .= '<div class="' . $checklist['bg_color'] . ' p-6 rounded-lg">';
                $html .= '<h3 class="font-bold text-xl mb-3 ' . $checklist['text_color'] . '">';
                $html .= '<i class="' . $checklist['icon'] . ' mr-2"></i>' . htmlspecialchars($checklist['title'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
                $html .= '</h3>';
                $html .= '<ul class="list-disc pl-5 space-y-2">';
                foreach ($checklist['items'] as $item) {
                    $html .= '<li>' . htmlspecialchars($item, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</li>';
                }
                $html .= '</ul></div>';
            }
            $html .= '</div>';
        }

        // References
        if (isset($content['references'])) {
            $html .= '<div class="space-y-4">';
            foreach ($content['references'] as $ref) {
                $html .= '<div class="' . $ref['bg_color'] . ' p-4 rounded-lg">';
                $html .= '<h4 class="font-bold ' . $ref['text_color'] . '">' . htmlspecialchars($ref['title'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</h4>';
                $html .= '<p>' . htmlspecialchars($ref['description'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</p>';
                $html .= '</div>';
            }
            $html .= '</div>';

            if (isset($content['disclaimer'])) {
                $html .= '<div class="text-center mt-8 text-sm text-gray-500">';
                $html .= '<p>' . htmlspecialchars($content['disclaimer'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</p>';
                $html .= '</div>';
            }
        }

        // Quiz
        if (isset($content['type']) && $content['type'] === 'quiz') {
            $html .= '<h2 class="section-title" id="quizQuestionTitle"></h2>';
            $html .= '<p id="quizQuestion" class="text-xl mb-4"></p>';
            $html .= '<div id="quizOptions"></div>';
            $html .= '<div id="quizExplanation" class="quiz-explanation"></div>';
        }

        // Dynamic content containers
        if (isset($content['features']) || isset($content['parameters']) || isset($content['alarms']) || isset($content['populations'])) {
            $html .= '<div id="details" class="mt-6 transition-all duration-500"></div>';
            $html .= '<div id="details-vent" class="mt-6 transition-all duration-500"></div>';
            $html .= '<div id="details-niv" class="mt-6 transition-all duration-500"></div>';
            $html .= '<div id="details-alarms" class="mt-6 transition-all duration-500"></div>';
            $html .= '<div id="details-special" class="mt-6 transition-all duration-500"></div>';
        }

        // Highlight boxes
        if (isset($content['highlight']) && is_array($content['highlight'])) {
            $highlight = $content['highlight'];
            $icon = $highlight['icon'] ?? 'fas fa-info-circle';
            $title = $highlight['title'] ?? 'Highlight';
            $content_text = $highlight['content'] ?? '';

            $html .= '<div class="highlight-box mt-6">';
            $html .= '<h3 class="font-bold text-lg"><i class="' . htmlspecialchars($icon, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '"></i> ' . htmlspecialchars($title, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</h3>';
            $html .= '<p>' . htmlspecialchars($content_text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</p>';
            $html .= '</div>';
        }

        if (isset($content['warning']) && is_array($content['warning'])) {
            $warning = $content['warning'];
            $icon = $warning['icon'] ?? 'fas fa-exclamation-triangle';
            $title = $warning['title'] ?? 'Warning';
            $content_text = $warning['content'] ?? '';

            $html .= '<div class="highlight-box mt-6 bg-red-50 border-red-500">';
            $html .= '<h3 class="font-bold text-lg text-red-800"><i class="' . htmlspecialchars($icon, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '"></i> ' . htmlspecialchars($title, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</h3>';
            $html .= '<p>' . htmlspecialchars($content_text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</p>';
            $html .= '</div>';
        }

        // Navigation
        $html .= self::renderSlideNavigation($slideId, $content, $totalSlides);

        return $html;
    }

    /**
     * Render slide navigation
     */
    private static function renderSlideNavigation($slideId, $content, $totalSlides) {
        $html = '<div class="flex justify-between mt-8">';

        if ($slideId > 1) {
            $html .= '<button class="btn btn-secondary" onclick="prevSlide()"><i class="fas fa-arrow-left"></i> Previous</button>';
        } else {
            $html .= '<div></div>'; // Spacer
        }

        if ($slideId < $totalSlides) {
            $action = isset($content['action']) ? 'onclick="' . $content['action'] . '()"' : 'onclick="nextSlide()"';
            $label = isset($content['action']) ? htmlspecialchars($content['action'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') : 'Next Step';
            $html .= '<button class="btn" ' . $action . '>' . $label . ' <i class="fas fa-arrow-right"></i></button>';
        } elseif ($slideId === $totalSlides - 2) { // Quiz slide
            $html .= '<button class="btn" onclick="startQuiz()">Take the Quiz <i class="fas fa-question-circle"></i></button>';
        } elseif ($slideId === $totalSlides - 1) { // Quiz slide
            $html .= '<button class="btn" onclick="nextQuizQuestion()" id="nextBtn" style="display: none;">Next Question <i class="fas fa-arrow-right"></i></button>';
        } else { // Last slide
            $html .= '<button class="btn" onclick="markCourseAsCompleted()">Mark as Complete <i class="fas fa-check-circle"></i></button>';
            $html .= '<button class="btn btn-secondary" onclick="resetPresentation()">Restart <i class="fas fa-redo"></i></button>';
        }

        $html .= '</div>';
        return $html;
    }

    /**
     * Render navigation elements
     */
    private static function renderNavigationElements($courseId) {
        $html = '<div id="author-box" class="author-box">';
        $html .= '<a href="https://x.com/I_am_Doctor" target="_blank">Made by AAliMD 🇸🇦</a>';
        $html .= '<button onclick="closeAuthorBox()" class="author-close-btn">&times;</button>';
        $html .= '</div>';

        $html .= '<a href="../../student/courses.php" class="home-btn" title="Back to Lessons"><i class="fas fa-home"></i></a>';
        $html .= '<a href="../../forums/course_forum.php?course_id=' . $courseId . '" class="forum-btn" title="Discussion Forum"><i class="fas fa-comments"></i></a>';

        $html .= '<button class="complete-btn" onclick="handleCourseCompletion()">';
        $html .= '<i class="fas fa-check-circle"></i>';
        $html .= '<span>Mark Course as Complete</span>';
        $html .= '</button>';

        return $html;
    }

    /**
     * Render basic course
     */
    private static function renderBasicCourse($courseData, $courseId) {
        return '<div class="course-content"><p>Basic course content would go here.</p></div>';
    }
}
