@props(['status', 'type' => 'vehicle'])
@php
$vehicleMap = [
    'pending'=>['badge-gray','Pending'],'in_yard'=>['badge-blue','In Yard'],
    'inspected'=>['badge-indigo','Inspected'],'selected'=>['badge-purple','Selected'],
    'loading'=>['badge-amber','Loading'],'loaded'=>['badge-orange','Loaded'],
    'in_transit'=>['badge-sky','In Transit'],'at_destination'=>['badge-teal','At Destination'],
    'delivered'=>['badge-green','Delivered'],'cancelled'=>['badge-red','Cancelled'],
];
$containerMap = [
    'open'=>['badge-green','Open'],'loading'=>['badge-amber','Loading'],
    'sealed'=>['badge-orange','Sealed'],'in_transit'=>['badge-sky','In Transit'],
    'arrived'=>['badge-teal','Arrived'],'cleared'=>['badge-indigo','Cleared'],
    'delivered'=>['badge-gray','Delivered'],
];
$selectionMap = [
    'draft'=>['badge-gray','Draft'],'submitted'=>['badge-blue','Submitted'],
    'approved'=>['badge-green','Approved'],'processing'=>['badge-amber','Processing'],
    'completed'=>['badge-indigo','Completed'],'cancelled'=>['badge-red','Cancelled'],
];
$map = $type === 'container' ? $containerMap : ($type === 'selection' ? $selectionMap : $vehicleMap);
[$cls, $label] = $map[$status] ?? ['badge-gray', ucfirst(str_replace('_',' ',$status))];
@endphp
<span class="{{ $cls }}">{{ $label }}</span>
