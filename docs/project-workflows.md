# Project Workflows

## المشروع الناشئ

`draft -> pending_review -> changes_requested|approved -> published -> fundraising_paused|funded -> archived`

الرفض أو التعليق يتمان بقرار موثق وسجل تدقيق. لا يُسمح بالنشر المباشر من صاحب المشروع.

## الاهتمام

`pending -> viewed -> accepted|rejected|withdrawn|expired`

## التفاوض

`initiated -> under_negotiation -> waiting_for_startup|waiting_for_investor -> accepted|rejected|withdrawn|expired|cancelled`

كل عرض مقابل ينشئ Version جديدًا ولا يعدّل النسخة السابقة.

## الصفقة

`new -> meeting_scheduled -> nda_pending -> nda_signed -> due_diligence -> term_sheet_negotiation -> term_sheet_signed -> contracts_pending -> payment_pending -> partially_funded -> funded -> completed`

كل انتقال يسجل في `deal_stage_histories` داخل Transaction.
