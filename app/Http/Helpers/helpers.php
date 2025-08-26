<?php

function formatDate($date, $format = 'd-m-Y h:i:A')
{
    if (!empty($date)) {
        return Carbon\Carbon::parse($date)->format($format);
    }
    return null;
}

function getDateBetweenGivenDate($startdate, $enddate)
{
    $period = new \DatePeriod(
        new \DateTime($startdate),
        new \DateInterval('P1D'),
        new \DateTime($enddate),
    );

    $date = [];
    foreach ($period as $key => $value) {
        $date[] = $value->format('Y-m-d');
    }
    return $date;
}

?>