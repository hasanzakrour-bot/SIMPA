<?php

declare(strict_types=1);

namespace Modules\StartupDocuments\Enums;

enum StartupDocumentType: string
{
    case PITCH_DECK = 'pitch_deck';
    case FEASIBILITY_STUDY = 'feasibility_study';
    case BUSINESS_PLAN = 'business_plan';
    case FINANCIAL_MODEL = 'financial_model';
    case LEGAL_DOCUMENT = 'legal_document';
    case COMPANY_CERTIFICATE = 'company_certificate';
    case COMMERCIAL_REGISTRATION = 'commercial_registration';
    case PATENT = 'patent';
    case PRODUCT_IMAGE = 'product_image';
    case PROTOTYPE_IMAGE = 'prototype_image';
    case CONTRACT = 'contract';
    case LETTER_OF_INTENT = 'letter_of_intent';
    case SALES_REPORT = 'sales_report';
    case MARKET_RESEARCH = 'market_research';
    case OTHER = 'other';
}
