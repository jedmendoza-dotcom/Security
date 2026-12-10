<?php
/**
 * php/derma_library.php - Dermatology Knowledge & Search Backend ("Google for Derma").
 * Provides structured descriptions of 34 common skin diseases, relevance-ranked search,
 * category filtering, and typo suggestions for authenticated users.
 */
declare(strict_types=1);

const DERMA_CATEGORIES = [
    'Inflammatory & Eczema',
    'Acne & Follicular',
    'Fungal & Yeast',
    'Viral & Bacterial',
    'Autoimmune & Chronic',
    'Pigmentation & Sun',
    'Allergic & Hives',
    'Scalp, Hair & Nails',
    'Benign & Growths',
];

function derma_popular_queries(): array
{
    return [
        'Eczema',
        'Acne',
        'Psoriasis',
        'Ringworm',
        'Tinea Versicolor',
        'Hives',
        'Rosacea',
        'Shingles',
        'Vitiligo',
        'Heat Rash',
        'Melasma',
        'Keratosis Pilaris',
    ];
}

/**
 * Master catalog of dermatological conditions with clear descriptions,
 * visual appearance notes, symptoms, common areas, triggers, and guidance.
 */
function derma_catalog(): array
{
    static $items = null;
    if ($items !== null) {
        return $items;
    }

    $items = [
        [
            'slug' => 'atopic-dermatitis',
            'name' => 'Atopic Dermatitis (Eczema)',
            'medical_name' => 'Atopic Dermatitis',
            'aliases' => ['eczema', 'atopic eczema', 'dry itchy skin', 'flexural rash', 'itchy patches'],
            'category' => 'Inflammatory & Eczema',
            'severity' => 'Chronic / Manageable',
            'contagious' => false,
            'summary' => 'A common chronic inflammatory skin condition that causes dry, intensely itchy, inflamed patches of skin.',
            'description' => 'Atopic dermatitis weakens the skin\'s natural moisture barrier, making skin overly sensitive to dryness, allergens, and irritants. It commonly flares up and calms down in cycles and often begins in childhood, though adults can develop it too.',
            'appearance' => 'Dry, scaly, or thickened plaques; appears pink to red on lighter skin and purplish-brown, dark brown, or ashy gray on darker skin tones.',
            'symptoms' => ['Intense itching, often worse at night', 'Dry, flaky, or cracked skin patches', 'Small raised bumps that may weep when scratched', 'Thickened leathery skin (lichenification) over time'],
            'common_areas' => ['Inner elbows', 'Behind the knees', 'Neck', 'Wrists', 'Ankles', 'Cheeks'],
            'triggers' => ['Dry weather', 'Harsh soaps or fragrances', 'Sweat and heat', 'Dust mites or pet dander', 'Stress'],
            'care_tips' => 'Moisturize daily with fragrance-free creams or ointments right after bathing, use lukewarm water, and wear soft breathable cotton clothing.',
            'see_doctor' => 'Consult a dermatologist if itching disrupts sleep, home moisturizing does not help, or you notice yellow crusting, pus, or spreading warmth.',
        ],
        [
            'slug' => 'contact-dermatitis',
            'name' => 'Contact Dermatitis',
            'medical_name' => 'Allergic / Irritant Contact Dermatitis',
            'aliases' => ['skin allergy', 'soap rash', 'nickel rash', 'poison ivy rash', 'irritant rash'],
            'category' => 'Allergic & Hives',
            'severity' => 'Mild–Moderate',
            'contagious' => false,
            'summary' => 'A localized skin reaction triggered by direct touch with an irritant (like harsh detergent) or an allergen (like nickel or fragrance).',
            'description' => 'Contact dermatitis occurs when the skin reacts to something that touches its surface. Irritant contact dermatitis happens quickly from friction or chemicals, while allergic contact dermatitis is a delayed immune reaction appearing 12 to 72 hours after exposure.',
            'appearance' => 'Well-defined itchy rash, redness or darkened patches, swelling, and sometimes tiny blisters strictly matching where the substance touched the skin.',
            'symptoms' => ['Itching, stinging, or burning sensation', 'Redness or darker discolored patches', 'Small blisters or oozing bumps', 'Dry, peeling, or cracked skin'],
            'common_areas' => ['Hands', 'Face and eyelids', 'Neck', 'Wrists (watch bands)', 'Earlobes'],
            'triggers' => ['Fragranced skincare or cosmetics', 'Nickel jewelry', 'Laundry detergents and dish soaps', 'Latex', 'Certain plants'],
            'care_tips' => 'Wash the area gently with cool water, stop using the suspected product, and soothe skin with cool compresses and bland barrier creams.',
            'see_doctor' => 'Seek medical care if the rash covers a large area, involves the eyes or mouth, or shows signs of infection.',
        ],
        [
            'slug' => 'seborrheic-dermatitis',
            'name' => 'Seborrheic Dermatitis',
            'medical_name' => 'Seborrheic Dermatitis',
            'aliases' => ['dandruff', 'flaky scalp', 'greasy scales', 'facial flaking', 'cradle cap'],
            'category' => 'Scalp, Hair & Nails',
            'severity' => 'Chronic / Manageable',
            'contagious' => false,
            'summary' => 'An inflammatory condition affecting oil-rich areas like the scalp, eyebrows, and sides of the nose, causing greasy flakes and redness.',
            'description' => 'Seborrheic dermatitis is linked to an inflammatory reaction to normal Malassezia yeast living on oily areas of the skin. It is not caused by poor hygiene and tends to flare during cold weather, illness, or periods of stress.',
            'appearance' => 'Yellowish or white greasy scales over pink, red, or hypopigmented patches around hair-bearing or oily skin zones.',
            'symptoms' => ['Persistent flaking (dandruff) on scalp or beard', 'Greasy or waxy scales', 'Mild to moderate itching', 'Redness or lighter patches around nose creases and eyebrows'],
            'common_areas' => ['Scalp', 'Eyebrows', 'Sides of the nose', 'Behind ears', 'Chest'],
            'triggers' => ['Cold dry weather', 'Stress and fatigue', 'Oily skin', 'Hormonal shifts'],
            'care_tips' => 'Over-the-counter antifungal or zinc pyrithione medicated shampoos left on for 5 minutes before rinsing often help control scalp flakes.',
            'see_doctor' => 'See a doctor if thick crusts form, hair shedding increases, or over-the-counter shampoos fail after a few weeks.',
        ],
        [
            'slug' => 'acne-vulgaris',
            'name' => 'Acne Vulgaris',
            'medical_name' => 'Acne Vulgaris',
            'aliases' => ['pimples', 'zits', 'blackheads', 'whiteheads', 'cystic acne', 'breakouts'],
            'category' => 'Acne & Follicular',
            'severity' => 'Mild–Moderate',
            'contagious' => false,
            'summary' => 'A common follicular condition caused by clogged pores, excess sebum, bacteria, and inflammation resulting in blackheads, whiteheads, or cysts.',
            'description' => 'Acne develops when hair follicles become plugged with oil (sebum) and dead skin cells. Cutibacterium acnes bacteria can multiply inside blocked pores, triggering deeper red papules, pustules, or painful nodules that may leave dark marks or scars.',
            'appearance' => 'Open blackheads, closed whiteheads, inflamed red bumps, pus-filled pimples, or deep tender cysts under the skin.',
            'symptoms' => ['Blackheads and whiteheads', 'Tender red bumps (papules)', 'Pus-tipped pimples (pustules)', 'Deep painful lumps or scarring'],
            'common_areas' => ['Face (forehead, cheeks, chin)', 'Chest', 'Upper back', 'Shoulders'],
            'triggers' => ['Hormonal fluctuations', 'Excess oil production', 'Pore-clogging cosmetics', 'Friction from helmets or masks', 'Stress'],
            'care_tips' => 'Wash gently twice daily with a mild cleanser, avoid picking or squeezing pimples, and use non-comedogenic skincare and sunscreen.',
            'see_doctor' => 'Consult a dermatologist early for painful deep cysts, scarring, or acne that does not improve after 8–12 weeks of gentle care.',
        ],
        [
            'slug' => 'rosacea',
            'name' => 'Rosacea',
            'medical_name' => 'Acne Rosacea',
            'aliases' => ['facial flushing', 'red cheeks', 'broken capillaries', 'sensitive red face'],
            'category' => 'Acne & Follicular',
            'severity' => 'Chronic / Manageable',
            'contagious' => false,
            'summary' => 'A chronic facial condition causing persistent central redness, flushing, visible small blood vessels, and sometimes acne-like bumps.',
            'description' => 'Rosacea primarily affects the central face—cheeks, nose, chin, and forehead. Unlike regular acne, rosacea does not produce blackheads and is often accompanied by heightened skin sensitivity, stinging, or eye irritation.',
            'appearance' => 'Persistent facial redness or dusky warmth, tiny dilated blood vessels (telangiectasias), and small dome-shaped red bumps.',
            'symptoms' => ['Frequent blushing or flushing', 'Burning or stinging sensation with skincare', 'Persistent redness across cheeks and nose', 'Pimple-like bumps without blackheads', 'Dry or gritty eyes (ocular rosacea)'],
            'common_areas' => ['Cheeks', 'Nose', 'Chin', 'Central forehead', 'Eyes'],
            'triggers' => ['Sun exposure', 'Hot drinks and spicy food', 'Alcohol', 'Extreme heat or cold', 'Emotional stress'],
            'care_tips' => 'Wear broad-spectrum SPF 30+ daily, use ultra-gentle fragrance-free cleansers, and keep a diary to identify personal flushing triggers.',
            'see_doctor' => 'See a dermatologist for prescription topical/oral treatments or if you experience eye redness, burning, or thickening of nasal skin.',
        ],
        [
            'slug' => 'perioral-dermatitis',
            'name' => 'Perioral Dermatitis',
            'medical_name' => 'Periorificial Dermatitis',
            'aliases' => ['mouth rash', 'steroid rash around mouth', 'chin bumps'],
            'category' => 'Acne & Follicular',
            'severity' => 'Mild–Moderate',
            'contagious' => false,
            'summary' => 'A cluster of tiny red or skin-colored bumps and mild scaling around the mouth, nose, or eyes—often triggered by topical steroids.',
            'description' => 'Perioral dermatitis mimics acne or eczema around the mouth while typically sparing a thin clear border right next to the lips. Using over-the-counter hydrocortisone on the face often causes temporary relief followed by a stronger rebound flare.',
            'appearance' => 'Tiny grouped papules and mild peeling around the mouth, nasolabial folds, or eyelids with a clear rim around the lips.',
            'symptoms' => ['Clusters of small red or pinkish bumps', 'Mild burning or tightness rather than intense itch', 'Light dry flaking around mouth and chin'],
            'common_areas' => ['Around the mouth', 'Chin', 'Around the nostrils', 'Around the eyes'],
            'triggers' => ['Topical steroid creams on the face', 'Inhaled steroids', 'Heavy occlusive creams', 'Fluoridated toothpaste in sensitive people'],
            'care_tips' => 'Avoid applying hydrocortisone or heavy oils to the face and switch to a bare-minimum gentle routine ("zero therapy").',
            'see_doctor' => 'A dermatologist can confirm the diagnosis and prescribe safe non-steroid topical or oral medications to clear flares.',
        ],
        [
            'slug' => 'folliculitis',
            'name' => 'Folliculitis',
            'medical_name' => 'Bacterial / Fungal Folliculitis',
            'aliases' => ['razor bumps', 'infected hair follicles', 'hot tub rash', 'shaving rash'],
            'category' => 'Acne & Follicular',
            'severity' => 'Mild–Moderate',
            'contagious' => false,
            'summary' => 'Inflammation or mild infection of hair follicles, appearing as small pimple-like bumps centered around hairs.',
            'description' => 'Folliculitis happens when hair follicles are irritated by shaving, tight clothing, or sweat, or infected by bacteria (like Staphylococcus) or yeast. Most mild cases resolve with gentle hygiene, though deeper boils require medical care.',
            'appearance' => 'Small uniform red bumps or white-headed pustules, each centered around a hair shaft.',
            'symptoms' => ['Clusters of tiny bumps around hair follicles', 'Mild tenderness or soreness', 'Itchiness or stinging', 'Small crusted spots'],
            'common_areas' => ['Beard area', 'Thighs and buttocks', 'Underarms', 'Scalp', 'Legs'],
            'triggers' => ['Shaving or waxing', 'Tight synthetic clothing', 'Heavy sweating', 'Unchlorinated hot tubs'],
            'care_tips' => 'Pause shaving the area, apply warm moist compresses, and wear loose breathable fabrics.',
            'see_doctor' => 'Seek medical care if bumps grow into large painful boils, spread rapidly, or come with fever.',
        ],
        [
            'slug' => 'hidradenitis-suppurativa',
            'name' => 'Hidradenitis Suppurativa',
            'medical_name' => 'Hidradenitis Suppurativa (Acne Inversa)',
            'aliases' => ['recurrent boils', 'underarm lumps', 'groin nodules', 'hs'],
            'category' => 'Acne & Follicular',
            'severity' => 'Needs Prompt Check',
            'contagious' => false,
            'summary' => 'A chronic inflammatory condition causing painful, recurring deep lumps and tunnels in skin folds where skin rubs together.',
            'description' => 'Hidradenitis suppurativa develops when hair follicles in friction areas become blocked and intensely inflamed. It is NOT caused by poor hygiene and is not contagious, though early dermatological care helps prevent scarring.',
            'appearance' => 'Deep tender nodules, draining abscesses, double-headed blackheads, and rope-like scars in skin folds.',
            'symptoms' => ['Painful pea-to-marble-sized lumps under the skin', 'Recurring abscesses that may leak fluid', 'Scarring or sinus tracts over time'],
            'common_areas' => ['Underarms', 'Groin', 'Inner thighs', 'Under the breasts', 'Buttocks'],
            'triggers' => ['Friction and heat', 'Smoking', 'Hormonal changes', 'Genetic predisposition'],
            'care_tips' => 'Wear loose friction-free clothing, avoid squeezing lumps, and use gentle antiseptic washes as advised by a clinician.',
            'see_doctor' => 'See a dermatologist early—specialized medical therapies can control flares and reduce long-term scarring.',
        ],
        [
            'slug' => 'plaque-psoriasis',
            'name' => 'Plaque Psoriasis',
            'medical_name' => 'Psoriasis Vulgaris',
            'aliases' => ['psoriasis', 'silvery scales', 'elbow plaques', 'autoimmune skin plaques'],
            'category' => 'Autoimmune & Chronic',
            'severity' => 'Chronic / Manageable',
            'contagious' => false,
            'summary' => 'An immune-mediated condition that speeds up skin cell turnover, forming well-defined raised plaques topped with silvery-white scales.',
            'description' => 'In psoriasis, overactive immune signals cause skin cells to build up rapidly on the surface in days instead of weeks. It is non-contagious and can also involve the nails (pitting) or joints (psoriatic arthritis).',
            'appearance' => 'Sharply bordered raised plaques covered with thick silvery-white scale; salmon-red on lighter skin and violet or dark brown on darker skin.',
            'symptoms' => ['Raised scaly plaques', 'Itching, soreness, or cracking', 'Silvery flakes that shed easily', 'Tiny dents (pitting) on fingernails'],
            'common_areas' => ['Outer elbows', 'Knees', 'Scalp', 'Lower back', 'Nails'],
            'triggers' => ['Skin injury (Koebner phenomenon)', 'Strep throat or infections', 'Stress', 'Cold weather', 'Certain medications'],
            'care_tips' => 'Keep skin well moisturized, avoid picking scales, and follow prescribed topical vitamin D, steroid, or light treatments.',
            'see_doctor' => 'Consult a dermatologist for an accurate diagnosis, especially if you also notice morning joint stiffness or swollen fingers/toes.',
        ],
        [
            'slug' => 'urticaria',
            'name' => 'Urticaria (Hives)',
            'medical_name' => 'Acute / Chronic Urticaria',
            'aliases' => ['hives', 'welts', 'wheals', 'allergic bumps', 'skin welts'],
            'category' => 'Allergic & Hives',
            'severity' => 'Mild–Moderate',
            'contagious' => false,
            'summary' => 'Sudden raised, intensely itchy skin welts (wheals) that shift locations and fade within hours as others appear.',
            'description' => 'Hives happen when mast cells in the skin release histamine, causing fluid to leak into the upper skin layer. Individual welts typically vanish within 24 hours without leaving bruises or scars, though outbreaks can be triggered by allergies, viral infections, stress, or pressure.',
            'appearance' => 'Raised, smooth, blanching welts of varying shapes and sizes with surrounding redness or pale centers.',
            'symptoms' => ['Sudden intensely itchy raised welts', 'Welts that change size and move around within hours', 'Warmth or stinging'],
            'common_areas' => ['Trunk', 'Arms and legs', 'Neck', 'Face'],
            'triggers' => ['Foods (shellfish, nuts, eggs)', 'Medications', 'Viral infections', 'Heat, cold, or tight pressure', 'Stress'],
            'care_tips' => 'Keep cool, avoid scratching or hot showers, and note any new foods, medicines, or infections before the flare.',
            'see_doctor' => 'Get emergency care immediately if hives occur with lip/tongue swelling, wheezing, throat tightness, or dizziness.',
        ],
        [
            'slug' => 'angioedema',
            'name' => 'Angioedema',
            'medical_name' => 'Angioedema',
            'aliases' => ['swollen lips', 'swollen eyelids', 'deep skin swelling'],
            'category' => 'Allergic & Hives',
            'severity' => 'Needs Prompt Check',
            'contagious' => false,
            'summary' => 'Deep swelling beneath the skin—most often around the eyes, lips, hands, or throat—frequently appearing alongside hives.',
            'description' => 'Unlike surface hives, angioedema affects deeper subcutaneous tissues. It can be caused by allergic reactions, certain blood pressure medications (ACE inhibitors), or hereditary factors.',
            'appearance' => 'Puffy, firm, poorly bordered swelling of the lips, eyelids, cheeks, or extremities without surface scaling.',
            'symptoms' => ['Rapid swelling of lips or eyelids', 'Tight, warm, or tingling feeling', 'May occur with or without surface hives'],
            'common_areas' => ['Lips', 'Eyelids', 'Tongue', 'Hands and feet'],
            'triggers' => ['Food or insect allergies', 'Medications (NSAIDs, ACE inhibitors)', 'Physical triggers'],
            'care_tips' => 'Monitor breathing closely and stop any suspected trigger medication only in consultation with a doctor.',
            'see_doctor' => 'Treat facial, tongue, or throat swelling with breathing difficulty or hoarse voice as an emergency.',
        ],
        [
            'slug' => 'tinea-corporis',
            'name' => 'Ringworm (Tinea Corporis)',
            'medical_name' => 'Tinea Corporis',
            'aliases' => ['ringworm', 'buni', 'circular fungal rash', 'ring rash'],
            'category' => 'Fungal & Yeast',
            'severity' => 'Infectious / Treatable',
            'contagious' => true,
            'summary' => 'A superficial fungal skin infection (not a worm) forming itchy, expanding ring-shaped patches with a raised scaly border.',
            'description' => 'Ringworm is caused by dermatophyte fungi that live on dead keratin in the outer skin layer. It spreads through skin-to-skin contact, shared towels, gym mats, or infected pets such as cats and dogs.',
            'appearance' => 'Round or oval scaly patches with a clearer center and an active, raised, scaly outer ring.',
            'symptoms' => ['Itchy circular or ring-shaped rash', 'Raised scaly outer edge', 'Slow outward expansion', 'Multiple overlapping rings'],
            'common_areas' => ['Arms', 'Legs', 'Torso', 'Neck'],
            'triggers' => ['Warm humid weather', 'Contact with infected people or pets', 'Shared towels or sportswear'],
            'care_tips' => 'Keep the area clean and dry, wash towels and clothes in hot water, and avoid steroid creams (which worsen fungal infections).',
            'see_doctor' => 'Ask a doctor or pharmacist for appropriate antifungal cream, or see a clinician if it covers wide areas or involves the scalp.',
        ],
        [
            'slug' => 'tinea-pedis',
            'name' => 'Athlete\'s Foot (Tinea Pedis)',
            'medical_name' => 'Tinea Pedis',
            'aliases' => ['athletes foot', 'alipunga', 'itchy toes', 'peeling foot rash'],
            'category' => 'Fungal & Yeast',
            'severity' => 'Infectious / Treatable',
            'contagious' => true,
            'summary' => 'A common contagious fungal infection causing itching, peeling, cracking, and burning between the toes or across the soles.',
            'description' => 'Tinea pedis thrives in warm, damp environments such as sweaty socks, tight shoes, and public shower floors. Left untreated, it can spread to the toenails or groin.',
            'appearance' => 'White soggy peeling skin between the 4th and 5th toes, dry moccasin-like scaling on soles, or small itchy blisters on the arch.',
            'symptoms' => ['Itching and stinging between toes', 'Peeling, flaking, or fissured skin', 'Unpleasant odor or dampness', 'Dry scaling on the sides of feet'],
            'common_areas' => ['Between toes', 'Soles of feet', 'Sides of feet'],
            'triggers' => ['Damp socks and closed shoes', 'Walking barefoot in locker rooms or pools', 'Excess foot sweating'],
            'care_tips' => 'Dry carefully between toes after bathing, wear moisture-wicking cotton/wool socks, rotate shoes to dry, and use flip-flops in public showers.',
            'see_doctor' => 'See a doctor if cracks become painful, red streaks spread up the foot, or if you have diabetes.',
        ],
        [
            'slug' => 'tinea-versicolor',
            'name' => 'Tinea Versicolor (An-an)',
            'medical_name' => 'Pityriasis Versicolor',
            'aliases' => ['an-an', 'white spots on back', 'sun fungus', 'yeast spots', 'pityriasis versicolor'],
            'category' => 'Fungal & Yeast',
            'severity' => 'Mild–Moderate',
            'contagious' => false,
            'summary' => 'A harmless overgrowth of normal skin yeast that produces flat, finely scaly patches lighter or darker than surrounding skin.',
            'description' => 'Tinea versicolor happens when Malassezia yeast—normally present on everyone\'s skin—grows more abundantly in heat, humidity, or oily skin. The yeast produces an acid that temporarily alters pigment, making patches stand out more after sun exposure.',
            'appearance' => 'Multiple small round-to-oval macules that may merge into larger patches with very fine dust-like scaling; lighter, pink, tan, or brown.',
            'symptoms' => ['Patches lighter or darker than natural skin tone', 'Fine powdery scaling when gently scratched', 'Mild itchiness especially when sweating'],
            'common_areas' => ['Upper back', 'Chest', 'Neck', 'Upper arms', 'Face (in warmer climates)'],
            'triggers' => ['Hot and humid weather', 'Heavy sweating', 'Oily skin'],
            'care_tips' => 'Antifungal washes or shampoos (ketoconazole or selenium sulfide) are commonly used; note that skin color takes weeks to even out even after the yeast clears.',
            'see_doctor' => 'Consult a clinician if patches spread widely or recur frequently so maintenance washes can be recommended.',
        ],
        [
            'slug' => 'cutaneous-candidiasis',
            'name' => 'Cutaneous Candidiasis (Skin Yeast)',
            'medical_name' => 'Cutaneous Candidiasis',
            'aliases' => ['yeast rash', 'intertrigo', 'skin fold rash', 'underbreast rash'],
            'category' => 'Fungal & Yeast',
            'severity' => 'Mild–Moderate',
            'contagious' => false,
            'summary' => 'A moist, bright-red, sore rash in warm skin folds caused by Candida yeast overgrowth.',
            'description' => 'Candida yeast flourishes in trapped moisture and warmth where skin rubs against skin. Classic candidiasis shows a beefy-red central patch surrounded by smaller "satellite" bumps or pustules just outside the main border.',
            'appearance' => 'Bright red or dark shiny rash in creases with smaller scattered red dots ("satellite lesions") around the edges.',
            'symptoms' => ['Burning, soreness, or itching in skin folds', 'Moist or macerated skin', 'Tiny satellite bumps near the main rash'],
            'common_areas' => ['Underarms', 'Under the breasts', 'Groin folds', 'Abdominal folds', 'Web spaces of fingers'],
            'triggers' => ['Trapped sweat and humidity', 'Tight clothing', 'Recent antibiotics', 'Elevated blood sugar'],
            'care_tips' => 'Keep folds dry and aired out, use absorbent breathable fabrics, and avoid heavy petroleum ointments on active yeast rashes.',
            'see_doctor' => 'See a doctor for targeted topical antifungals or if rashes recur often.',
        ],
        [
            'slug' => 'onychomycosis',
            'name' => 'Fungal Nail Infection (Onychomycosis)',
            'medical_name' => 'Onychomycosis',
            'aliases' => ['nail fungus', 'thick yellow toenail', 'brittle nail'],
            'category' => 'Scalp, Hair & Nails',
            'severity' => 'Chronic / Manageable',
            'contagious' => true,
            'summary' => 'A slow-developing fungal infection of fingernails or toenails causing thickening, yellowing, and crumbly edges.',
            'description' => 'Onychomycosis occurs when fungi enter under the nail plate through tiny cracks or athlete\'s foot. Nails grow slowly, so clearing a fungal nail infection requires patience and consistent treatment.',
            'appearance' => 'Yellow, white, or brownish nail discoloration with thickened, brittle, chalky, or lifting nail edges.',
            'symptoms' => ['Yellow or white streaks in the nail', 'Thickened or distorted nail shape', 'Crumbling debris under the nail tip', 'Nail separating slightly from the bed'],
            'common_areas' => ['Toenails (especially big toe)', 'Fingernails'],
            'triggers' => ['Untreated athlete\'s foot', 'Damp footwear', 'Minor nail trauma', 'Shared nail tools'],
            'care_tips' => 'Keep nails trimmed straight across, sanitize clippers, and wear breathable shoes.',
            'see_doctor' => 'Consult a clinician to confirm fungus (since psoriasis and trauma look similar) before starting oral or topical nail therapy.',
        ],
        [
            'slug' => 'herpes-simplex',
            'name' => 'Cold Sores (Herpes Simplex)',
            'medical_name' => 'Herpes Simplex Virus (HSV-1)',
            'aliases' => ['cold sore', 'fever blister', 'lip blister', 'hsv'],
            'category' => 'Viral & Bacterial',
            'severity' => 'Infectious / Treatable',
            'contagious' => true,
            'summary' => 'A common viral flare producing a cluster of tiny, tingling fluid-filled blisters on or near the lip border.',
            'description' => 'HSV-1 stays dormant in nerve cells after an initial infection and can reactivate periodically. Most people feel a warning tingle or itch a day before blisters appear, and lesions typically crust and heal in 7 to 10 days.',
            'appearance' => 'Grouped tiny clear blisters on a tender base that break, ooze slightly, and form a golden-brown crust.',
            'symptoms' => ['Early tingling, itching, or burning before bumps appear', 'Cluster of small fluid blisters', 'Crusting and tenderness while healing'],
            'common_areas' => ['Lip border', 'Corners of the mouth', 'Chin or nostrils'],
            'triggers' => ['Sunburn', 'Fever or colds', 'Stress and lack of sleep', 'Lip irritation'],
            'care_tips' => 'Avoid kissing or sharing utensils/lip balm during an active sore, wash hands after touching the area, and protect lips with SPF balm.',
            'see_doctor' => 'See a doctor if sores happen very frequently, spread near the eye, or do not heal within two weeks.',
        ],
        [
            'slug' => 'shingles',
            'name' => 'Shingles (Herpes Zoster)',
            'medical_name' => 'Herpes Zoster',
            'aliases' => ['shingles', 'nerve rash', 'one-sided blister rash', 'zoster'],
            'category' => 'Viral & Bacterial',
            'severity' => 'Needs Prompt Check',
            'contagious' => true,
            'summary' => 'A painful, blistering rash caused by reactivation of the chickenpox virus, almost always appearing in a band on one side of the body.',
            'description' => 'Shingles follows a single nerve path (dermatome), so it stops cleanly at the body\'s midline. Burning, stabbing pain, or tingling often begins 1 to 3 days before the blisters appear. Starting antiviral medicine within 72 hours helps shorten recovery.',
            'appearance' => 'Clusters of fluid-filled blisters arranged in a stripe or band strictly on the left or right side of the torso, neck, or face.',
            'symptoms' => ['Burning, shooting pain, or skin sensitivity on one side', 'Fluid-filled blisters in a band pattern', 'Mild fever, fatigue, or headache'],
            'common_areas' => ['One side of chest or waist', 'One side of back', 'One side of forehead/face'],
            'triggers' => ['Aging', 'Physical stress or illness', 'Weakened immune system'],
            'care_tips' => 'Keep the rash covered and clean, wear loose clothing, and avoid contact with pregnant individuals, newborns, or immunocompromised people until blisters crust.',
            'see_doctor' => 'Seek prompt medical care within 72 hours for antiviral therapy—especially immediately if blisters appear on the nose, forehead, or near an eye.',
        ],
        [
            'slug' => 'molluscum-contagiosum',
            'name' => 'Molluscum Contagiosum',
            'medical_name' => 'Molluscum Contagiosum',
            'aliases' => ['dimpled bumps', 'pearly bumps', 'viral skin bumps'],
            'category' => 'Viral & Bacterial',
            'severity' => 'Infectious / Treatable',
            'contagious' => true,
            'summary' => 'Smooth, firm, dome-shaped bumps with a tiny central dimple caused by a harmless poxvirus.',
            'description' => 'Molluscum spreads via direct skin contact, scratching, or shared towels and swimming gear. In healthy individuals it eventually clears on its own over months, though avoiding scratching keeps it from spreading to nearby skin.',
            'appearance' => 'Small (2–5 mm) flesh-colored or pearly pink smooth domes with a pinpoint dimple in the center.',
            'symptoms' => ['Smooth firm bumps with a central dimple', 'Usually painless unless inflamed', 'Surrounding eczema-like patch in some cases'],
            'common_areas' => ['Trunk', 'Underarms', 'Inner thighs', 'Face (in children)'],
            'triggers' => ['Close skin-to-skin contact', 'Shared towels or pool gear', 'Scratching existing bumps'],
            'care_tips' => 'Cover bumps with clothing or bandages during sports, avoid shaving over bumps, and do not squeeze them.',
            'see_doctor' => 'A dermatologist can discuss gentle removal options if bumps spread rapidly or persist.',
        ],
        [
            'slug' => 'viral-warts',
            'name' => 'Common & Plantar Warts',
            'medical_name' => 'Verruca Vulgaris / Plantaris',
            'aliases' => ['warts', 'kulugo', 'plantar wart', 'rough finger bump', 'hpv wart'],
            'category' => 'Viral & Bacterial',
            'severity' => 'Infectious / Treatable',
            'contagious' => true,
            'summary' => 'Rough, grainy skin growths caused by human papillomavirus (HPV) in the top skin layer, often showing tiny black dots.',
            'description' => 'Warts develop slowly after HPV enters tiny breaks in the skin. Plantar warts on the soles grow inward from walking pressure and can feel like stepping on a pebble.',
            'appearance' => 'Rough, cauliflower-like or flat hardened bumps; tiny pinpoint black dots (clotted capillaries) are often visible inside.',
            'symptoms' => ['Rough grainy skin bump', 'Pain when walking (plantar warts)', 'Tiny dark pinpoint dots on the surface'],
            'common_areas' => ['Fingers and knuckles', 'Around nails', 'Soles of the feet', 'Knees'],
            'triggers' => ['Minor skin cuts or nail biting', 'Walking barefoot in damp areas'],
            'care_tips' => 'Avoid picking or filing dry warts (which spreads the virus) and keep plantar warts covered when barefoot.',
            'see_doctor' => 'See a doctor if a wart bleeds, changes rapidly, is on the face, or if you have diabetes or poor circulation.',
        ],
        [
            'slug' => 'impetigo',
            'name' => 'Impetigo',
            'medical_name' => 'Impetigo',
            'aliases' => ['honey crust rash', 'bacterial skin sore', 'contagious sores'],
            'category' => 'Viral & Bacterial',
            'severity' => 'Infectious / Treatable',
            'contagious' => true,
            'summary' => 'A contagious superficial bacterial skin infection known for fragile sores that ooze and dry into honey-colored crusts.',
            'description' => 'Impetigo happens when Staphylococcus or Streptococcus bacteria enter minor scratches, insect bites, or eczema-broken skin. It responds quickly to prescription topical or oral antibiotics.',
            'appearance' => 'Red sores or blisters around the nose and mouth that burst easily and leave thick yellowish "honey-colored" crusts.',
            'symptoms' => ['Fragile blisters or raw red sores', 'Yellow-brown honey-like crusts', 'Mild itching or soreness'],
            'common_areas' => ['Around nose and mouth', 'Hands', 'Forearms', 'Legs'],
            'triggers' => ['Minor cuts or insect bites', 'Scratching eczema', 'Warm humid weather'],
            'care_tips' => 'Wash hands often, use separate towels and pillowcases, and avoid scratching.',
            'see_doctor' => 'See a healthcare provider for antibiotic ointment or oral medication to clear the infection and stop spread.',
        ],
        [
            'slug' => 'cellulitis',
            'name' => 'Cellulitis',
            'medical_name' => 'Cellulitis',
            'aliases' => ['spreading red warm skin', 'skin infection', 'swollen painful leg'],
            'category' => 'Viral & Bacterial',
            'severity' => 'Needs Prompt Check',
            'contagious' => false,
            'summary' => 'A deeper bacterial skin infection causing expanding warmth, swelling, tenderness, and redness—requires prompt medical antibiotics.',
            'description' => 'Cellulitis occurs when bacteria enter deeper layers of skin through a cut, cracked athlete\'s foot, or ulcer. Unlike eczema or contact dermatitis, cellulitis usually affects one side only and progresses rapidly with pain and warmth.',
            'appearance' => 'Expanding, poorly bordered area of swollen, tight, shiny, warm, and tender skin.',
            'symptoms' => ['Rapidly spreading warmth and tenderness', 'Swelling and tight shiny skin', 'Fever, chills, or feeling unwell', 'Red streaks moving outward'],
            'common_areas' => ['Lower legs', 'Arms', 'Face'],
            'triggers' => ['Untreated cuts or punctures', 'Cracked skin from athlete\'s foot', 'Leg swelling'],
            'care_tips' => 'Do not delay evaluation—mark the border lightly with a pen to help a clinician track how fast it is spreading.',
            'see_doctor' => 'Seek urgent medical evaluation the same day, or emergency care immediately if accompanied by fever, chills, or rapid spread.',
        ],
        [
            'slug' => 'scabies',
            'name' => 'Scabies',
            'medical_name' => 'Scabies (Sarcoptes scabiei)',
            'aliases' => ['galis aso', 'night itch', 'mites rash', 'finger web rash'],
            'category' => 'Viral & Bacterial',
            'severity' => 'Infectious / Treatable',
            'contagious' => true,
            'summary' => 'An intensely itchy infestation by microscopic mites, characteristically worse at night and often affecting finger webs and wrists.',
            'description' => 'Scabies spreads through prolonged skin-to-skin contact or shared bedding among household members. The intense itching is an allergic reaction to the mites and takes weeks to calm even after successful treatment.',
            'appearance' => 'Tiny itchy bumps, scratch marks, and faint thread-like burrow lines between fingers, wrists, and belt line.',
            'symptoms' => ['Severe itching that worsens noticeably at night', 'Small red bumps or tiny blisters', 'Thin wavy burrow tracks', 'Household contacts also itching'],
            'common_areas' => ['Between fingers', 'Inner wrists', 'Elbows', 'Waistline', 'Underarms'],
            'triggers' => ['Close skin contact', 'Shared bedding or clothing'],
            'care_tips' => 'All close household contacts usually need treatment at the same time, and bedding/clothes should be washed in hot water.',
            'see_doctor' => 'See a doctor for prescription medicated lotion/cream—over-the-counter creams will not eliminate mites.',
        ],
        [
            'slug' => 'vitiligo',
            'name' => 'Vitiligo',
            'medical_name' => 'Vitiligo',
            'aliases' => ['white skin patches', 'pigment loss', 'depigmented patches'],
            'category' => 'Pigmentation & Sun',
            'severity' => 'Chronic / Manageable',
            'contagious' => false,
            'summary' => 'An autoimmune condition in which pigment-producing cells (melanocytes) stop working, creating smooth, milky-white patches.',
            'description' => 'Vitiligo causes well-defined areas of complete pigment loss without scaling or pain. It is non-contagious and can appear symmetrically on hands, face, or around body openings.',
            'appearance' => 'Smooth, flat, milky-white or chalk-white patches with sharp borders and no surface flaking.',
            'symptoms' => ['Smooth white patches of skin', 'Sometimes premature whitening of hair within a patch', 'Sunburns easily in depigmented areas'],
            'common_areas' => ['Hands and fingers', 'Around eyes and mouth', 'Elbows and knees', 'Feet'],
            'triggers' => ['Autoimmune predisposition', 'Skin trauma or sunburn'],
            'care_tips' => 'Protect depigmented skin daily with broad-spectrum sunscreen SPF 30+ since white patches lack natural UV protection.',
            'see_doctor' => 'A dermatologist can confirm vitiligo (using a Wood\'s lamp) and discuss repigmentation creams or phototherapy.',
        ],
        [
            'slug' => 'melasma',
            'name' => 'Melasma',
            'medical_name' => 'Melasma',
            'aliases' => ['pekas', 'dark facial patches', 'pregnancy mask', 'sun spots'],
            'category' => 'Pigmentation & Sun',
            'severity' => 'Chronic / Manageable',
            'contagious' => false,
            'summary' => 'Symmetrical brown or grayish-brown patches on the face triggered by UV light, visible light, heat, and hormones.',
            'description' => 'Melasma is a benign pigment disorder that commonly appears on the cheeks, forehead, bridge of the nose, and upper lip. Sunlight—and even indoor visible light and heat—can quickly darken patches.',
            'appearance' => 'Flat, blotchy, symmetrical brown or gray-brown patches on sun-exposed areas of the face.',
            'symptoms' => ['Painless flat brown or gray-brown facial patches', 'Darkens noticeably after sun or heat exposure'],
            'common_areas' => ['Cheeks', 'Forehead', 'Upper lip', 'Bridge of nose'],
            'triggers' => ['Sun and UV exposure', 'Heat (cooking, saunas)', 'Pregnancy or hormonal birth control', 'Irritating skincare'],
            'care_tips' => 'Daily tinted mineral sunscreen (containing iron oxides + zinc oxide) and a wide-brimmed hat are the cornerstone of fading and preventing melasma.',
            'see_doctor' => 'See a dermatologist before trying strong bleaching creams—unsafe products can cause rebound darkening.',
        ],
        [
            'slug' => 'post-inflammatory-hyperpigmentation',
            'name' => 'Post-Inflammatory Hyperpigmentation (PIH)',
            'medical_name' => 'Post-Inflammatory Hyperpigmentation',
            'aliases' => ['dark marks', 'acne dark spots', 'pih', 'blemish marks'],
            'category' => 'Pigmentation & Sun',
            'severity' => 'Mild–Moderate',
            'contagious' => false,
            'summary' => 'Flat dark brown or tan spots left behind after acne, insect bites, burns, or eczema heal.',
            'description' => 'PIH is not a true scar—it is temporary excess melanin produced while skin recovers from inflammation. Marks fade gradually over months, though sun exposure slows fading.',
            'appearance' => 'Flat tan, brown, or dark gray-brown spots strictly matching sites of earlier pimples, scratches, or rashes.',
            'symptoms' => ['Flat dark spots after healed blemishes or rashes', 'No raised or sunken texture', 'Gradual fading over time'],
            'common_areas' => ['Face', 'Back and chest', 'Legs (after bug bites)'],
            'triggers' => ['Picking pimples or scabs', 'Skin inflammation', 'Unprotected sun exposure'],
            'care_tips' => 'Avoid picking blemishes, treat active acne early, and apply broad-spectrum sunscreen every morning.',
            'see_doctor' => 'A dermatologist can suggest safe brightening ingredients like azelaic acid, niacinamide, or retinoids.',
        ],
        [
            'slug' => 'actinic-keratosis',
            'name' => 'Actinic Keratosis',
            'medical_name' => 'Actinic (Solar) Keratosis',
            'aliases' => ['sun damaged spot', 'rough scaly sun spot', 'precancerous spot'],
            'category' => 'Benign & Growths',
            'severity' => 'Needs Prompt Check',
            'contagious' => false,
            'summary' => 'A rough, sandpaper-like scaly spot on chronically sun-exposed skin that can occasionally progress to skin cancer.',
            'description' => 'Actinic keratoses develop from years of cumulative UV exposure. They are often easier to feel with a fingertip than to see, feeling like a tiny dry scab or piece of sandpaper that keeps returning in the same spot.',
            'appearance' => 'Small rough, gritty, scaly pink, skin-colored, or brownish spot on sun-exposed skin.',
            'symptoms' => ['Rough sandpaper texture that returns after peeling', 'Mild tenderness when bumped', 'Persistent scaly patch on face, scalp, or hands'],
            'common_areas' => ['Forehead and cheeks', 'Bald scalp', 'Ears', 'Forearms', 'Back of hands'],
            'triggers' => ['Long-term unprotected sun exposure', 'Tanning beds', 'Fair sun-sensitive skin'],
            'care_tips' => 'Use daily SPF 30+, wear sun-protective hats, and do not pick persistent rough spots.',
            'see_doctor' => 'Have any persistent rough, crusted, or tender sun-exposed spot checked by a dermatologist.',
        ],
        [
            'slug' => 'basal-cell-carcinoma',
            'name' => 'Basal Cell Carcinoma (Warning Signs)',
            'medical_name' => 'Basal Cell Carcinoma',
            'aliases' => ['pearly bump', 'non-healing sore', 'bcc', 'skin cancer bump'],
            'category' => 'Benign & Growths',
            'severity' => 'Needs Prompt Check',
            'contagious' => false,
            'summary' => 'The most common skin cancer, often appearing as a shiny pearly bump or a sore that bleeds, crusts, and refuses to heal.',
            'description' => 'Basal cell carcinoma grows slowly on sun-exposed areas and rarely spreads to distant organs, but early removal prevents local tissue damage. A classic clue is a "pimple" or sore on the face that repeatedly crusts and bleeds for over a month.',
            'appearance' => 'Translucent pearly or waxy bump with tiny visible blood vessels, or a flat pink scar-like patch or recurring crusted sore.',
            'symptoms' => ['Sore that bleeds easily and fails to heal after 4 weeks', 'Pearly or rolled-edge bump', 'Oozing or crusting center'],
            'common_areas' => ['Nose', 'Cheeks', 'Forehead', 'Ears', 'Neck and upper trunk'],
            'triggers' => ['Cumulative UV sun exposure', 'History of sunburns'],
            'care_tips' => 'Monitor any new bump or non-healing sore and practice strict daily sun protection.',
            'see_doctor' => 'Schedule a dermatology skin exam promptly for any bump or sore that has not healed within 3–4 weeks.',
        ],
        [
            'slug' => 'melanoma-abcde',
            'name' => 'Melanoma (ABCDE Warning Signs)',
            'medical_name' => 'Cutaneous Melanoma',
            'aliases' => ['changing mole', 'black irregular mole', 'melanoma', 'abcde mole'],
            'category' => 'Benign & Growths',
            'severity' => 'Needs Prompt Check',
            'contagious' => false,
            'summary' => 'A serious pigment-cell skin cancer detected early using the ABCDE rule: Asymmetry, Border irregularity, Color variation, Diameter >6mm, Evolving.',
            'description' => 'Melanoma can arise in an existing mole or appear as a brand-new dark spot—including on palms, soles, or under nails. Recognizing an "ugly duckling" spot that looks different from your other moles or changes over weeks is critical.',
            'appearance' => 'Asymmetrical spot with jagged borders, multiple shades (brown, black, tan, pink, white), or a dark streak under a nail.',
            'symptoms' => ['A: Asymmetry (two halves do not match)', 'B: Border uneven, notched, or blurred', 'C: Color shows multiple uneven shades', 'D: Diameter larger than 6 mm (pencil eraser)', 'E: Evolving in size, shape, color, or bleeding'],
            'common_areas' => ['Back', 'Legs', 'Face', 'Palms, soles, and nail beds'],
            'triggers' => ['Intense intermittent sunburns', 'Tanning beds', 'Many moles or family history'],
            'care_tips' => 'Perform monthly head-to-toe skin self-checks and protect skin from UV rays.',
            'see_doctor' => 'See a dermatologist promptly for any evolving, bleeding, or unusual dark spot—early melanoma is highly treatable.',
        ],
        [
            'slug' => 'seborrheic-keratosis',
            'name' => 'Seborrheic Keratosis',
            'medical_name' => 'Seborrheic Keratosis',
            'aliases' => ['stuck-on warty spot', 'age spot bump', 'benign brown growth'],
            'category' => 'Benign & Growths',
            'severity' => 'Mild–Moderate',
            'contagious' => false,
            'summary' => 'Common harmless, non-cancerous skin growths that look waxy, scaly, or "stuck on" like melted candle wax.',
            'description' => 'Seborrheic keratoses become more common with age and tend to run in families. Although they can look alarming because of dark brown or black colors, they are completely benign—yet a dermatologist should check any new dark spot to rule out melanoma.',
            'appearance' => 'Waxy, slightly raised, tan-to-dark-brown or black plaque with a crumbly "stuck-on" look.',
            'symptoms' => ['Painless raised waxy growth', 'Occasionally snags on clothing and feels itchy'],
            'common_areas' => ['Chest', 'Back', 'Temples and face', 'Neck'],
            'triggers' => ['Aging', 'Genetics'],
            'care_tips' => 'Avoid picking or scratching growths; wear soft fabrics if one rubs against clothing.',
            'see_doctor' => 'Have a doctor examine any dark or changing spot first so it is not confused with melanoma.',
        ],
        [
            'slug' => 'alopecia-areata',
            'name' => 'Alopecia Areata',
            'medical_name' => 'Alopecia Areata',
            'aliases' => ['patchy hair loss', 'round bald spot', 'autoimmune hair loss'],
            'category' => 'Scalp, Hair & Nails',
            'severity' => 'Chronic / Manageable',
            'contagious' => false,
            'summary' => 'An autoimmune condition causing sudden, smooth, round or oval patches of hair loss on the scalp or beard without scarring.',
            'description' => 'In alopecia areata, immune cells mistakenly target hair follicles, causing hair to shed in smooth coin-shaped patches. The hair follicles remain alive, so hair can often regrow spontaneously or with dermatologic treatment.',
            'appearance' => 'Smooth, clean, coin-sized bald patches on the scalp or beard with no redness or thick scaling.',
            'symptoms' => ['Sudden round or oval hairless patches', 'Short broken "exclamation mark" hairs near edges', 'Occasional nail pitting'],
            'common_areas' => ['Scalp', 'Beard', 'Eyebrows'],
            'triggers' => ['Autoimmune predisposition', 'Major illness or stress'],
            'care_tips' => 'Protect exposed scalp areas with sunscreen or hats and handle remaining hair gently.',
            'see_doctor' => 'See a dermatologist to confirm alopecia areata (and rule out scalp ringworm) and discuss targeted treatments.',
        ],
        [
            'slug' => 'keratosis-pilaris',
            'name' => 'Keratosis Pilaris ("Chicken Skin")',
            'medical_name' => 'Keratosis Pilaris',
            'aliases' => ['chicken skin', 'strawberry legs', 'bumpy upper arms', 'kp'],
            'category' => 'Inflammatory & Eczema',
            'severity' => 'Mild–Moderate',
            'contagious' => false,
            'summary' => 'A harmless, very common condition causing tiny rough keratin bumps—often compared to goosebumps or chicken skin—on upper arms and thighs.',
            'description' => 'Keratosis pilaris occurs when keratin (a normal skin protein) forms tiny plugs inside hair follicles. It is completely benign and tends to look bumpier in dry weather and smoother in humid summer months.',
            'appearance' => 'Numerous tiny rough bumps around hair follicles, sometimes with faint surrounding pinkness or dark dots.',
            'symptoms' => ['Rough, sandpaper-like tiny bumps', 'Dry skin', 'Rarely mildly itchy'],
            'common_areas' => ['Back of upper arms', 'Front of thighs', 'Cheeks', 'Buttocks'],
            'triggers' => ['Dry skin and cold weather', 'Genetics (common with eczema)'],
            'care_tips' => 'Use gentle moisturizing lotions containing urea, lactic acid, or salicylic acid, and avoid harsh scrubbing which worsens redness.',
            'see_doctor' => 'No medical treatment is required, though a dermatologist can recommend gentle smoothing creams if bothered.',
        ],
        [
            'slug' => 'miliaria',
            'name' => 'Heat Rash (Miliaria / Bungang Araw)',
            'medical_name' => 'Miliaria Rubra',
            'aliases' => ['bungang araw', 'prickly heat', 'sweat rash', 'heat bumps'],
            'category' => 'Inflammatory & Eczema',
            'severity' => 'Mild–Moderate',
            'contagious' => false,
            'summary' => 'Tiny, prickly, itchy bumps or clear pinpoint blisters caused by blocked sweat ducts in hot, humid weather.',
            'description' => 'Heat rash occurs when sweat gets trapped under the skin instead of evaporating. It is very common during tropical heat, fever, or after wearing tight non-breathable clothes.',
            'appearance' => 'Clusters of tiny pinpoint red bumps or small clear sweat droplets/blisters.',
            'symptoms' => ['Prickling, stinging, or itchy sensation', 'Tiny clustered bumps in sweaty areas'],
            'common_areas' => ['Neck', 'Upper back and chest', 'Underarms', 'Skin folds'],
            'triggers' => ['Hot humid weather', 'Heavy sweating', 'Tight synthetic fabrics', 'Heavy greasy ointments'],
            'care_tips' => 'Cool down in shade or air conditioning, take cool showers, pat dry, and wear loose lightweight cotton clothes.',
            'see_doctor' => 'See a doctor if bumps fill with pus, become increasingly painful, or come with fever.',
        ],
        [
            'slug' => 'pityriasis-rosea',
            'name' => 'Pityriasis Rosea',
            'medical_name' => 'Pityriasis Rosea',
            'aliases' => ['herald patch', 'christmas tree rash', 'oval scaly rash'],
            'category' => 'Inflammatory & Eczema',
            'severity' => 'Mild–Moderate',
            'contagious' => false,
            'summary' => 'A self-limiting rash that often begins with one larger oval "herald patch" followed days later by smaller oval spots across the trunk.',
            'description' => 'Pityriasis rosea is believed to be triggered by a benign viral reaction and commonly affects teens and young adults. Smaller oval patches often line up along skin creases on the back in a "Christmas tree" pattern and fade on their own in 6 to 10 weeks.',
            'appearance' => 'One larger oval salmon/brown scaly patch ("herald patch") followed by dozens of smaller oval patches with fine inner scale.',
            'symptoms' => ['Initial single larger oval patch', 'Later spread of smaller oval spots on trunk', 'Mild to moderate itching'],
            'common_areas' => ['Chest', 'Back', 'Abdomen', 'Upper arms and thighs'],
            'triggers' => ['Suspected benign viral trigger'],
            'care_tips' => 'Use gentle fragrance-free moisturizers and lukewarm showers; avoid overheating which increases itch.',
            'see_doctor' => 'See a clinician to confirm the diagnosis—especially if spots appear on palms or soles, which require ruling out other conditions.',
        ],
    ];

    return $items;
}

function derma_find(string $slug): ?array
{
    foreach (derma_catalog() as $item) {
        if ($item['slug'] === $slug) {
            return $item;
        }
    }
    return null;
}

/**
 * Google-style dermatology search engine across names, aliases, symptoms,
 * appearance, body locations, triggers, and descriptions.
 */
function derma_search(string $query = '', string $category = '', int $limit = 40): array
{
    $queryClean = mb_substr(trim($query), 0, 100);
    $catClean   = in_array($category, DERMA_CATEGORIES, true) ? $category : '';
    $catalog    = derma_catalog();

    // Filter by category first if selected
    $pool = $catClean !== ''
        ? array_values(array_filter($catalog, fn($d) => $d['category'] === $catClean))
        : $catalog;

    if ($queryClean === '') {
        return [
            'query'        => '',
            'category'     => $catClean,
            'total'        => count($pool),
            'results'      => array_slice($pool, 0, $limit),
            'did_you_mean' => null,
        ];
    }

    $qLower = mb_strtolower($queryClean);
    $rawTokens = preg_split('/[\s,;|\/]+/u', $qLower, -1, PREG_SPLIT_NO_EMPTY) ?: [];
    $stopWords = ['skin', 'disease', 'diseases', 'rash', 'on', 'my', 'the', 'and', 'or', 'of', 'in', 'with', 'for', 'a', 'an', 'is', 'what'];
    $tokens = array_values(array_filter($rawTokens, fn($t) => mb_strlen($t) >= 2 && !in_array($t, $stopWords, true)));
    if (!$tokens) {
        $tokens = $rawTokens;
    }

    $scored = [];
    foreach ($pool as $item) {
        $nameL     = mb_strtolower($item['name']);
        $medL      = mb_strtolower($item['medical_name']);
        $catL      = mb_strtolower($item['category']);
        $aliasL    = mb_strtolower(implode(' | ', $item['aliases']));
        $symL      = mb_strtolower(implode(' | ', $item['symptoms']));
        $areaL     = mb_strtolower(implode(' | ', $item['common_areas']));
        $trigL     = mb_strtolower(implode(' | ', $item['triggers']));
        $descL     = mb_strtolower($item['summary'] . ' ' . $item['description'] . ' ' . $item['appearance']);

        $score = 0;

        // Exact / prefix / phrase boosts
        if ($nameL === $qLower || $medL === $qLower || in_array($qLower, array_map('mb_strtolower', $item['aliases']), true)) {
            $score += 140;
        } elseif (str_starts_with($nameL, $qLower) || str_starts_with($medL, $qLower)) {
            $score += 95;
        } elseif (str_contains($nameL, $qLower) || str_contains($medL, $qLower) || str_contains($aliasL, $qLower)) {
            $score += 70;
        }

        if (str_contains($symL, $qLower) || str_contains($descL, $qLower) || str_contains($areaL, $qLower)) {
            $score += 40;
        }

        // Token-by-token scoring
        $matchedTokens = 0;
        foreach ($tokens as $tok) {
            $tokScore = 0;
            if (str_contains($nameL, $tok))  $tokScore += 28;
            if (str_contains($aliasL, $tok)) $tokScore += 24;
            if (str_contains($medL, $tok))   $tokScore += 22;
            if (str_contains($symL, $tok))   $tokScore += 18;
            if (str_contains($areaL, $tok))  $tokScore += 14;
            if (str_contains($trigL, $tok))  $tokScore += 10;
            if (str_contains($descL, $tok))  $tokScore += 9;
            if (str_contains($catL, $tok))   $tokScore += 7;

            if ($tokScore > 0) {
                $matchedTokens++;
                $score += $tokScore;
            }
        }

        $minNeeded = count($tokens) <= 1 ? 1 : (int)ceil(count($tokens) * 0.5);
        if ($score > 0 && $matchedTokens >= $minNeeded) {
            $item['_score'] = $score + ($matchedTokens * 12);
            $scored[] = $item;
        }
    }

    usort($scored, fn($a, $b) => $b['_score'] <=> $a['_score'] ?: strcmp($a['name'], $b['name']));

    $didYouMean = null;
    if (!$scored && mb_strlen($qLower) >= 3) {
        $bestPct = 0.0;
        foreach ($catalog as $item) {
            $candidates = array_merge([$item['name'], $item['medical_name']], $item['aliases']);
            foreach ($candidates as $cand) {
                similar_text($qLower, mb_strtolower($cand), $pct);
                if ($pct > $bestPct) {
                    $bestPct = $pct;
                    $didYouMean = $cand;
                }
            }
        }
        if ($bestPct < 52.0) {
            $didYouMean = null;
        }
    }

    $results = array_map(function ($item) {
        unset($item['_score']);
        return $item;
    }, array_slice($scored, 0, $limit));

    return [
        'query'        => $queryClean,
        'category'     => $catClean,
        'total'        => count($scored),
        'results'      => $results,
        'did_you_mean' => $didYouMean,
    ];
}
