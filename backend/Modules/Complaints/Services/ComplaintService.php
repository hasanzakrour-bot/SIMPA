<?php

declare(strict_types=1);
namespace Modules\Complaints\Services;
use App\Models\User; use Modules\AuditLogs\Services\AuditLogger; use Modules\Complaints\Enums\ComplaintStatus; use Modules\Complaints\Models\Complaint;
final class ComplaintService { public function __construct(private readonly AuditLogger $audit){} public function create(User $user,array $data): Complaint{$complaint=Complaint::query()->create([...$data,'reported_by_user_id'=>$user->id,'status'=>ComplaintStatus::OPEN]);$this->audit->log($user,'complaint.created',$complaint);return $complaint->fresh('reporter');} public function review(User $actor,Complaint $complaint,array $data): Complaint{$before=$complaint->toArray();$status=ComplaintStatus::from($data['status']);$complaint->update([...$data,'resolved_at'=>in_array($status,[ComplaintStatus::RESOLVED,ComplaintStatus::REJECTED],true)?now():null]);$this->audit->log($actor,'complaint.reviewed',$complaint,$before,$complaint->fresh()->toArray());return $complaint->fresh(['reporter','assignee']);} }
