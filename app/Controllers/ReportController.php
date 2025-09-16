<?php
namespace App\Controllers;
use Spipu\Html2Pdf\Html2Pdf;

class ReportController extends BaseController
{
  public function getReport1(): string
  {
    return view('Reports/reporte1');
  }
}