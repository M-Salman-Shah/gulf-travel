<?php
declare(strict_types = 1);
namespace App\Services;

use App\Models\Document;
use App\Models\Documents\DefaultSection;
use App\Models\Traveler;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

/**
 * Class UserRegistrationService
 *
 * @package   App\Services
 *
 * @author    Faisal Shah <faisalshah4004@gmail.com>
 *
 * @copyright 2025 CodeFlexTech.com
 * @version   1.0
 */
class UserRegistrationService
{
    /**
     * Function register
     *
     * @param array $data
     *
     * @return \App\Models\User
     */
    public function register(array $data): User
    {
        $user = User::create([
                                 'name'          => $data['name'],
                                 'email'         => $data['email'],
                                 'password'      => Hash::make($data['password']),
                                 'trial_ends_at' => now()->addDays(TRIAL_ENDS_AT),
                             ]);
        $user->assignRole(USER_ROLE_ADMIN);
        $traveler = Traveler::create([
                                         'user_id'    => $user->id,
                                         'name'       => 'My Travel Agency',
                                         'email'      => 'info' . $user->id . '@example.com',
                                         'contact_no' => '+971 50 123 4567',
                                         'address'    => 'PO Box 12345, Dubai, UAE',
                                     ]);
        $user->traveler_id = $traveler->id;
        $user->save();
        $sections = DefaultSection::all();
        foreach ($sections as $section) {
            $dashboardSection = $traveler->dashboardSections()->create([
                                                                           'name'       => $section->name,
                                                                           'sort_order' => $section->sort_order,
                                                                       ]);
            if (! empty($section->documents)) {
                $documents = is_string($section->documents) ? json_decode($section->documents, true) : $section->documents;
                foreach ($documents as $doc) {
                    $dashboardSection->requiredDocuments()->create([
                                                                       'name'        => $doc['name'],
                                                                       'sort_order'  => $doc['sort_order'] ?? 0,
                                                                   ]);
                }
            }
        }

        return $user;
    }
}
