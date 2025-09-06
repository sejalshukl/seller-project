<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KbmcPropertySurvey extends Model
{
    use HasFactory;

    protected $fillable = [
       'malmata_types',
       'ward',
       'address',
       'survey_no',
       'group_no',
       'part_no',
       'state_of_affairs',
       'compound_wall',
       'is_eligible_to_admission',
       'area',
       'type_of_property_transfer',
       'construction_year',
       'geo_location',
       'other_information',
       'property_layout',
       'survey_no_doc',
       'seven_tewelve',
       'estimates',
       'techinal_section',
       'administrative_approval',
       'final_bill',
       'user_id',
       'is_draft',
       'pic_one',
       'pic_two',
       'pic_three',
       'pic_four',
       'sub_malmata',
       'breadth',
       'length',
       'longitude',
       'lattitude',
       'user',
       'present_condition',
       'is_it_in_use',
       'is_it_rented',
       'malmata_main_type',
       'malmata_sub_type',
       'other_doc',
       'oc_cc_doc',
       'conversion_deed',
       'tdr_documents',
       'rented_has_been_fixed',
       'reservation_num'
    ];
}
