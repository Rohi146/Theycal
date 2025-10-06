<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DynamicVcard;

class SectionOrderController extends Controller
{
    public function getSections($vcardId)
    {
        $dynamicVcard = DynamicVcard::where('vcard_id', $vcardId)->first();

        if (!$dynamicVcard) {
            return response()->json(['status' => 'error', 'message' => 'VCard not found'], 404);
        }

        // Retrieve sections and sort them based on the stored order
        $sections = [];
        for ($i = 1; $i <= 10; $i++) {
            if (!empty($dynamicVcard["section_name_$i"])) {
                $sections[] = [
                    'name' => $dynamicVcard["section_name_$i"],
                    'order' => $dynamicVcard["section_order_$i"]
                ];
            }
        }

        // Sort sections by order number
        usort($sections, function ($a, $b) {
            return $a['order'] - $b['order'];
        });

        return response()->json(['status' => 'success', 'sections' => $sections]);
    }

}
