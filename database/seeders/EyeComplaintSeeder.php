<?php

namespace Database\Seeders;

use App\Models\Complaint;
use Illuminate\Database\Seeder;

class EyeComplaintSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $complaints = [
            'Eye discomfort',
            'Aching pain in or around the eye',
            'Pain when moving the eye',
            'Pain when blinking',
            'Pressure sensation in or around the eye',
            'Tenderness around the eye',
            'Pain behind the eye',
            'Red patch or blood spot in the white of the eye',
            'Eyelid redness',
            'Eyelid crusting',
            'Sticky eyelids on waking',
            'Eyelids stuck together in the morning',
            'Thick or mucus-like eye discharge',
            'Eye discharge that returns during the day',
            'Watery eyes in wind or cold weather',
            'Stinging sensation in the eyes',
            'Eye irritation from dust or smoke',
            'Itching with eyelid swelling',
            'Swelling around the eye',
            'Eye strain after reading or screen use',
            'Difficulty focusing the eyes',
            'Difficulty changing focus between near and far',
            'Headache after reading or screen use',
            'Difficulty seeing clearly at a distance',
            'Difficulty seeing clearly up close',
            'Blurred vision in one eye',
            'Blurred vision in both eyes',
            'Sudden blurred vision',
            'Gradually worsening vision',
            'Fluctuating vision',
            'Cloudy or hazy vision',
            'Dim or dulled vision',
            'Reduced vision',
            'Sudden partial vision loss',
            'Sudden complete vision loss',
            'Difficulty seeing in low light',
            'Glare from bright lights',
            'Glare while driving at night',
            'Difficulty adapting to darkness',
            'Difficulty reading small print',
            'Wavy or bent lines in vision',
            'Straight lines appear distorted',
            'Missing patch in vision',
            'Dark curtain or shadow in vision',
            'Dark spots or specks in vision',
            'Cobweb-like floaters in vision',
            'Sudden increase in floaters',
            'Double vision when looking in certain directions',
            'Double vision that goes away when either eye is closed',
            'Difficulty judging distances',
            'Poor depth perception',
            'Reduced side vision',
            'Distortion in central vision',
            'Colors appear faded or different',
            'Difficulty recognizing faces due to vision',
            'Eyes appear misaligned',
            'One eye turns inward',
            'One eye turns outward',
            'Squinting to see clearly',
            'Excessive blinking',
            'Eyelid twitching',
            'Eye twitching',
            'Drooping eyelid',
            'Difficulty opening an eyelid',
            'Difficulty closing an eyelid',
            'Eyelid pain or tenderness',
            'Crusting along the eyelash line',
            'Eyelashes rubbing against the eye',
            'Eyelashes turning inward',
            'Eyelashes falling out',
            'Contact lenses feel uncomfortable',
            'Difficulty tolerating contact lenses',
            'Redness after wearing contact lenses',
            'Blurred vision with contact lenses',
            'Dry eyes while wearing contact lenses',
            'Difficulty removing contact lenses',
            'Eye pain after contact lens use',
            'Eye irritation after an eye injury',
            'Eye pain after eye surgery',
            'Redness after eye surgery',
            'Blurred vision after eye surgery',
            'Chemical splash or product in the eye',
            'Eye injury or trauma',
            'Something stuck in the eye',
            'Bulging appearance of the eye',
        ];

        $sortOrder = (int) (Complaint::query()->max('sort_order') ?? -1) + 1;

        foreach ($complaints as $name) {
            $complaint = Complaint::query()->firstOrCreate(
                ['name' => $name],
                ['sort_order' => $sortOrder, 'is_active' => true],
            );

            if ($complaint->wasRecentlyCreated) {
                $sortOrder++;
            }
        }
    }
}
