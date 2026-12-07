<?php

namespace Database\Seeders;

use App\Models\Faq;
use App\Models\FaqCategory;
use App\Models\Service;
use App\Models\ServiceCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * EdyTech launch content.
 *
 * Run once with:
 * php artisan db:seed --class=EdyTechLaunchContentSeeder
 *
 * Review every service against EdyTech's actual capabilities before launch.
 * Prices and fixed turnaround promises are intentionally omitted.
 */
class EdyTechLaunchContentSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedServices();
        $this->seedFaqs();
    }

    private function seedServices(): void
    {
        $groups = [
            'Phone Repairs' => [
                [
                    'title' => 'Phone Diagnostics',
                    'short' => 'A structured assessment to identify phone faults before repair work begins.',
                    'description' => 'When a phone is not behaving as expected, accurate diagnosis is the first step. EdyTech assesses the reported fault, checks relevant functions and explains the recommended next step before proceeding.',
                    'problems' => 'Unexpected shutdowns, charging problems, display issues, audio faults, liquid exposure or general performance problems.',
                    'symptoms' => 'The device may fail to start, respond inconsistently, lose a particular function or show an error.',
                    'approach' => 'Initial inspection, fault reproduction and appropriate diagnostic checks. Findings and repair options are discussed with the customer.',
                    'duration' => 'Depends on the fault and device',
                    'featured' => true,
                ],
                [
                    'title' => 'iPhone Screen Replacement',
                    'short' => 'Screen assessment and replacement for supported iPhone models.',
                    'description' => 'EdyTech assesses damaged iPhone displays and can provide screen replacement for supported models. The available screen options, condition and expected result are explained before work is approved.',
                    'problems' => 'Cracked display glass, display lines, black screen, touch failure or display damage.',
                    'symptoms' => 'Visible cracks, unresponsive touch areas, flickering, lines or no image.',
                    'approach' => 'Confirm the display fault, inspect the device and fit a compatible replacement where appropriate, followed by functional checks.',
                    'duration' => 'Depends on iPhone model and parts availability',
                    'featured' => true,
                ],
                [
                    'title' => 'Android Screen Replacement',
                    'short' => 'Display inspection and screen replacement for supported Android phones.',
                    'description' => 'Screen replacement support for selected Android devices. EdyTech checks the model and damage first, then confirms parts availability and the repair quote.',
                    'problems' => 'Cracked glass, damaged display panel, touch problems or a blank screen.',
                    'symptoms' => 'Lines, black patches, flickering, dead touch areas or visible impact damage.',
                    'approach' => 'Device identification, display assessment, compatible part confirmation and post-repair testing.',
                    'duration' => 'Depends on model and parts availability',
                    'featured' => false,
                ],
                [
                    'title' => 'Phone Battery Replacement',
                    'short' => 'Battery health and power assessment with replacement for supported devices.',
                    'description' => 'If your phone struggles to hold charge or shuts down unexpectedly, EdyTech can assess the battery and related power behaviour. Replacement is offered for supported models after inspection.',
                    'problems' => 'Reduced battery life, unexpected shutdowns, slow charging or battery-related performance issues.',
                    'symptoms' => 'The charge drops quickly, the phone switches off unexpectedly or battery condition warnings appear.',
                    'approach' => 'Check battery condition and charging behaviour, confirm compatibility and test the device after replacement.',
                    'duration' => 'Depends on model and parts availability',
                    'featured' => false,
                ],
                [
                    'title' => 'Charging Port Repair',
                    'short' => 'Inspection and repair of charging connection faults on supported phones.',
                    'description' => 'Charging problems can come from debris, connector wear, port damage or faults elsewhere in the charging circuit. EdyTech checks the cause before recommending a repair.',
                    'problems' => 'Intermittent charging, loose cable connection or failure to charge.',
                    'symptoms' => 'The phone charges only at certain angles, disconnects repeatedly or does not detect a cable.',
                    'approach' => 'Inspect the port and charging path, distinguish connector faults from board-level faults and confirm the appropriate repair.',
                    'duration' => 'Depends on diagnosis and model',
                    'featured' => true,
                ],
                [
                    'title' => 'Phone Camera Repair',
                    'short' => 'Camera fault diagnosis and replacement options for supported phones.',
                    'description' => 'EdyTech assesses camera issues such as focus problems, camera errors or a damaged camera module and advises on the available repair options.',
                    'problems' => 'Camera not opening, focus failure, blurry images or damaged camera glass/module.',
                    'symptoms' => 'Camera app errors, persistent blur, shaking image or a visibly damaged lens area.',
                    'approach' => 'Test the camera functions, inspect for physical damage and confirm whether a module or related fault is responsible.',
                    'duration' => 'Depends on model and parts availability',
                    'featured' => false,
                ],
                [
                    'title' => 'Phone Speaker and Microphone Repair',
                    'short' => 'Diagnosis of call audio, loudspeaker and microphone problems.',
                    'description' => 'Audio problems can affect calls, voice notes, media playback and speakerphone use. EdyTech checks the affected audio functions and identifies a suitable repair path.',
                    'problems' => 'Low or distorted sound, no loudspeaker audio, microphone failure or poor call audio.',
                    'symptoms' => 'Other people cannot hear you, media is silent or sound cuts in and out.',
                    'approach' => 'Test microphones and speakers, inspect relevant components and connectors, then recommend repair based on findings.',
                    'duration' => 'Depends on the fault and device',
                    'featured' => false,
                ],
                [
                    'title' => 'Water-Damaged Phone Assessment',
                    'short' => 'Careful inspection of phones exposed to liquid, with repair options based on findings.',
                    'description' => 'Liquid exposure can affect multiple parts of a phone and symptoms may change over time. EdyTech assesses the device and explains what can and cannot be established from inspection.',
                    'problems' => 'Liquid exposure, corrosion concerns, failure to start or functions failing after contact with moisture.',
                    'symptoms' => 'Unexpected behaviour, charging issues, audio/display faults or a phone that no longer powers on.',
                    'approach' => 'Inspect the device for signs of liquid exposure and corrosion, assess affected areas and discuss possible next steps. A successful repair cannot be guaranteed.',
                    'duration' => 'Assessment time varies with the extent of damage',
                    'featured' => false,
                ],
                [
                    'title' => 'Phone Software Troubleshooting',
                    'short' => 'Help diagnosing supported operating-system, update and software-related problems.',
                    'description' => 'EdyTech can assess selected software-related phone faults, including update errors, recovery issues and operating-system problems. Data implications are discussed before any restore or reset.',
                    'problems' => 'Failed updates, repeated restart issues, recovery screen problems or software errors.',
                    'symptoms' => 'The device may get stuck during startup, display an update error or fail to complete an update.',
                    'approach' => 'Identify the device and error, assess available recovery options and explain any risk of data loss before proceeding.',
                    'duration' => 'Depends on the error and device condition',
                    'featured' => false,
                ],
            ],
            'Motherboard and Microsoldering' => [
                [
                    'title' => 'iPhone Motherboard Repair',
                    'short' => 'Component-level diagnosis and repair of supported iPhone logic-board faults.',
                    'description' => 'For faults that cannot be resolved by replacing an external part, EdyTech offers board-level diagnosis and microsoldering on supported iPhone models.',
                    'problems' => 'Board-related power, charging, signal or function faults.',
                    'symptoms' => 'The phone may not start, may have a persistent fault or may remain faulty after basic part-level checks.',
                    'approach' => 'Carry out board-level diagnostics, identify the affected circuit where possible and discuss the proposed repair before work begins.',
                    'duration' => 'Depends on model, fault and component availability',
                    'featured' => true,
                ],
                [
                    'title' => 'No Power and Boot Failure Diagnosis',
                    'short' => 'Board-level assessment for phones that will not start or cannot complete startup.',
                    'description' => 'A phone that will not power on can have several possible causes. EdyTech checks the device systematically rather than assuming a single component is responsible.',
                    'problems' => 'No power, restart loops, startup failure or failure to boot after an incident.',
                    'symptoms' => 'No response to the power button, repeated restarts or failure to reach the operating system.',
                    'approach' => 'Inspect the device, perform relevant electrical and board-level checks, then explain the findings and repair options.',
                    'duration' => 'Diagnosis and repair time vary by fault',
                    'featured' => true,
                ],
                [
                    'title' => 'Charging Circuit and Power IC Diagnosis',
                    'short' => 'Advanced diagnosis of charging and power-management faults at component level.',
                    'description' => 'When a charging issue is not caused by the cable, adapter or port, the fault may involve circuitry on the motherboard. EdyTech assesses supported devices at component level.',
                    'problems' => 'Persistent charging failure, abnormal power behaviour or charging faults after port inspection.',
                    'symptoms' => 'The phone may not recognise a charger, charge inconsistently or show other power-related symptoms.',
                    'approach' => 'Check the charging path and related board circuitry, identify the suspected fault and confirm the repair plan.',
                    'duration' => 'Depends on diagnosis and board condition',
                    'featured' => false,
                ],
                [
                    'title' => 'Board-Level Microsoldering',
                    'short' => 'Precision component-level repair for supported smartphone motherboard faults.',
                    'description' => 'Microsoldering involves working with small components and connections on electronic circuit boards. EdyTech uses diagnostic findings to determine whether a board-level repair is appropriate.',
                    'problems' => 'Damaged board connections, component-level faults and selected motherboard issues.',
                    'symptoms' => 'A device may have a persistent fault that remains after external components have been checked.',
                    'approach' => 'Inspect and diagnose the board, identify the affected area and carry out an appropriate precision repair where feasible.',
                    'duration' => 'Varies by board, fault and parts availability',
                    'featured' => true,
                ],
                [
                    'title' => 'Short Circuit and Board Fault Diagnosis',
                    'short' => 'Electrical assessment to help locate short-circuit and abnormal current faults.',
                    'description' => 'A short circuit or abnormal current draw can prevent a phone from operating correctly. EdyTech performs a structured assessment to help locate the affected area.',
                    'problems' => 'Suspected short circuits, abnormal current draw or board-related power faults.',
                    'symptoms' => 'The phone may fail to start, behave abnormally or develop a fault after damage or previous repair.',
                    'approach' => 'Use appropriate diagnostic equipment and board inspection to narrow down the fault before discussing repair options.',
                    'duration' => 'Depends on complexity of the board fault',
                    'featured' => false,
                ],
            ],
            'Microsoldering Training' => [
                [
                    'title' => 'Practical Microsoldering Training',
                    'short' => 'A three-month, face-to-face microsoldering programme with practical smartphone motherboard repair training.'
                    'description' => 'EdyTech offers a three-month, face-to-face microsoldering training programme for learners who want to develop practical smartphone motherboard repair skills. Training is conducted in person with guided, hands-on workshop practice. You do not need to bring or purchase tools or equipment for the programme: EdyTech provides the tools and equipment required for training. Apply through the Microsoldering Training Application page to express your interest. The team will follow up with programme details and the next steps.'
                    'problems' => 'For learners who want structured, practical training in precision soldering and smartphone motherboard repair.'
                    'symptoms' => 'Suitable for applicants interested in developing hands-on smartphone motherboard repair and microsoldering skills. Applications are reviewed by the EdyTech team.'
                    'approach' => 'The three-month programme is delivered face-to-face and combines guided instruction with practical workshop sessions. EdyTech provides the tools and equipment required; students do not need to bring their own.'
                    'duration' => '3 months · Face-to-face training'
                    'featured' => true,
                ],
            ],
        ];

        $categoryOrder = 0;
        $serviceOrder = 0;

        foreach ($groups as $categoryName => $items) {
            $category = ServiceCategory::updateOrCreate(
                ['slug' => Str::slug($categoryName)],
                ['name' => $categoryName, 'sort_order' => ++$categoryOrder, 'is_active' => true]
            );

            foreach ($items as $item) {
                $title = $item['title'];
                $service = Service::withTrashed()->firstOrNew([
                    'slug' => Str::slug($title),
                ]);

                if ($service->trashed()) {
                    $service->restore();
                }

                $service->fill([
                        'service_category_id' => $category->id,
                        'title' => $title,
                        'short_description' => $item['short'],
                        'description' => $item['description'],
                        'common_problems' => $item['problems'],
                        'symptoms' => $item['symptoms'],
                        'repair_approach' => $item['approach'],
                        'estimated_duration' => $item['duration'],
                        'starting_price' => null,
                        'price_note' => 'Contact EdyTech for an assessment and current quote.',
                        'is_featured' => $item['featured'],
                        'is_published' => true,
                        'is_available' => true,
                        'sort_order' => ++$serviceOrder,
                        'seo_title' => $title.' | EdyTech',
                        'seo_description' => $item['short'],
                    ])->save();
            }
        }
    }

    private function seedFaqs(): void
    {
        $groups = [
            'General Questions' => [
                ['What types of devices does EdyTech work on?', 'EdyTech focuses on supported smartphones, including iPhone and selected Android models. The exact models and available services should be confirmed with the team before booking.'],
                ['Where is EdyTech located?', 'Please contact EdyTech directly for the current workshop address and directions before visiting.'],
                ['Do I need an appointment?', 'Booking ahead is recommended so the team can review your issue and advise whether the right parts and equipment are available.'],
            ],
            'Repair Services' => [
                ['How do I book a repair?', 'Use the Book a Repair form on this website and provide your contact details, device model and a clear description of the problem. The team will follow up to discuss the next steps.'],
                ['Can you repair motherboard-level faults?', 'Yes. EdyTech provides board-level diagnosis and microsoldering for supported smartphone models. The repair option depends on the device and the fault found during diagnosis.'],
                ['Can every phone be repaired?', 'No repair can be guaranteed before inspection. Parts availability, the extent of damage, previous repair attempts and the condition of the motherboard can all affect whether a repair is possible.'],
                ['Do you repair water-damaged phones?', 'EdyTech can assess phones exposed to liquid. Liquid damage can affect several components and may continue to cause problems, so a successful repair cannot be guaranteed.'],
                ['Will my data be safe during a repair?', 'The team will explain any repair steps that could affect data. Where possible, back up your device before handing it in. Some software procedures, including restores, can erase data.'],
                ['Should I bring my charger or accessories?', 'Bring the charger or cable if the problem is related to charging. For other faults, the team will let you know if any accessories are needed.'],
                ['How long will my repair take?', 'Turnaround depends on the device, fault, parts availability and diagnostic findings. EdyTech will provide an estimate after reviewing the device; complex board repairs may take longer.'],
            ],
            'Pricing and Payments' => [
                ['How much does a repair cost?', 'The price depends on the phone model, fault, parts required and repair complexity. Contact EdyTech or submit a booking request for an assessment and current quote.'],
                ['Do you provide a quote before repairing?', 'The team should explain the findings and proposed cost before proceeding with a repair. Ask for confirmation if anything about the quote is unclear.'],
                ['Do you use original or aftermarket parts?', 'Part options depend on the model and supplier availability. Ask the team to explain the available options and any differences before approving the repair.'],
            ],
            'Warranty and Aftercare' => [
                ['Do repairs come with a warranty?', 'Warranty coverage depends on the type of repair and parts used. EdyTech will confirm the applicable coverage and terms for your specific repair before you proceed.'],
                ['What should I do if the same problem returns?', 'Contact EdyTech with your repair reference and explain what has happened. The team can review the previous repair and advise on the next step under the applicable terms.'],
            ],
            'Microsoldering Training' => [
                ['Does EdyTech offer microsoldering training?',
                            'How long does the microsoldering training programme last?',
                            'Is the microsoldering training online or face-to-face?',
                            'Do I need to bring my own tools or equipment?',
                            'How do I apply for microsoldering training?', 'Yes. EdyTech offers a three-month, face-to-face microsoldering training programme focused on practical smartphone motherboard repair skills.'],
                ['How long does the microsoldering training programme last?', 'The microsoldering training programme runs for three months.'],
                ['Is the microsoldering training online or face-to-face?', 'The programme is conducted face-to-face at the EdyTech training facility, with practical workshop sessions.'],
                ['Do I need to bring my own tools or equipment?', 'No. EdyTech provides all the tools and equipment required for the training. You do not need to purchase or bring your own tools.'],
                ['How do I apply for microsoldering training?', 'Visit the Microsoldering Training Application page, complete the application form and submit your details. The EdyTech team will follow up about the next steps.'],
                ['Do I need previous repair experience to apply?', 'Submit an application with your background and experience. The EdyTech team will review your details and advise you on the programme requirements.']
                ['Do I need repair experience before joining?', 'Entry requirements depend on the current training programme. Contact EdyTech with your experience level so the team can advise which training option is suitable.'],
                ['What will I learn during training?', 'Training may cover bench safety, tool familiarity, soldering fundamentals, component handling and guided smartphone board-repair practice. Request the current syllabus before enrolling.'],
                ['How do I enrol for training?', 'Send an enquiry through the contact page or contact EdyTech directly. The team can provide current dates, fees, availability and enrolment details.'],
            ],
        ];

        $categoryOrder = 0;
        $faqOrder = 0;

        foreach ($groups as $categoryName => $questions) {
            $category = FaqCategory::updateOrCreate(
                ['slug' => Str::slug($categoryName)],
                ['name' => $categoryName, 'sort_order' => ++$categoryOrder, 'is_active' => true]
            );

            foreach ($questions as [$question, $answer]) {
                Faq::updateOrCreate(
                    ['question' => $question],
                    [
                        'faq_category_id' => $category->id,
                        'answer' => $answer,
                        'sort_order' => ++$faqOrder,
                        'is_featured' => in_array($question, [
                            'How do I book a repair?',
                            'What types of devices does EdyTech work on?',
                            'How much does a repair cost?',
                            'Does EdyTech offer microsoldering training?',
                        ], true),
                        'is_published' => true,
                    ]
                );
            }
        }
    }
}
