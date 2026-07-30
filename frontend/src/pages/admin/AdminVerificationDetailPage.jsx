import { useMutation, useQuery } from '@tanstack/react-query'
import { useState } from 'react'
import { Link, useNavigate, useParams } from 'react-router-dom'
import { Alert, FormField, InlineLoader, PageHeader, PageLoader, StatusBadge } from '../../components/Ui'
import { queryClient } from '../../app/queryClient'
import { useLocale } from '../../contexts/LocaleContext'
import { getApiError } from '../../services/apiClient'
import { verificationService } from '../../services/verificationService'
import { downloadBlob } from '../../utils/payload'

export function AdminVerificationDetailPage() {
  const { id } = useParams()
  const navigate = useNavigate()
  const locale = useLocale()
  const [status, setStatus] = useState('verified')
  const [requestedChanges, setRequestedChanges] = useState('')
  const [rejectionReason, setRejectionReason] = useState('')
  const [expiresAt, setExpiresAt] = useState('')
  const [error, setError] = useState('')
  const query = useQuery({ queryKey: ['admin', 'verification', id], queryFn: () => verificationService.adminShow(id) })
  const review = useMutation({ mutationFn: () => verificationService.review(id, { status, requested_changes: status === 'changes_requested' ? requestedChanges : null, rejection_reason: status === 'rejected' ? rejectionReason : null, expires_at: expiresAt || null }), onSuccess: (data) => { queryClient.setQueryData(['admin', 'verification', id], data); queryClient.invalidateQueries({ queryKey: ['admin', 'verifications'] }); navigate('/app/admin/verifications') }, onError: (err) => setError(getApiError(err)) })
  const download = async (document) => { try { downloadBlob(await verificationService.downloadDocument(document.id), document.original_name) } catch (err) { setError(getApiError(err)) } }
  if (query.isLoading) return <PageLoader />
  const item = query.data

  return <div className="page-stack"><PageHeader eyebrow={locale.t('review.detailEyebrow')} title={locale.t('review.detailTitle', { id: item.id })} description={`${item.user?.name || ''} · ${item.user?.email || ''}`} actions={<Link className="button button-secondary" to="/app/admin/verifications">{locale.t('review.back')}</Link>} /><div className="detail-grid"><section className="content-card"><div className="verification-head"><div><span>{locale.t('review.status')}</span><StatusBadge status={item.status} /></div><div><span>{locale.t('review.type')}</span><strong>{locale.t(`verification.types.${item.type}`, { defaultValue: item.type })}</strong></div><div><span>{locale.t('review.submittedAt')}</span><strong>{item.submitted_at ? locale.formatDateTime(item.submitted_at) : '—'}</strong></div></div><h2>{locale.t('review.documents')}</h2><div className="document-list">{item.documents?.map((document) => <article className="document-row" key={document.id}><div><strong>{document.original_name}</strong><span>{locale.t(`verification.documentsTypes.${document.document_type}`, { defaultValue: document.document_type })} · {(document.size_bytes / 1024).toFixed(1)} KB</span></div><button className="text-button" type="button" onClick={() => download(document)}>{locale.t('review.secureDownload')}</button></article>)}</div></section><aside className="content-card review-card"><h2>{locale.t('review.decision')}</h2><Alert type="error">{error}</Alert><FormField label={locale.t('review.decisionLabel')}><select value={status} onChange={(event) => setStatus(event.target.value)}><option value="verified">{locale.t('review.approve')}</option><option value="changes_requested">{locale.t('review.requestChanges')}</option><option value="rejected">{locale.t('review.reject')}</option></select></FormField>{status === 'changes_requested' && <FormField label={locale.t('review.requestedChanges')} required><textarea rows="6" value={requestedChanges} onChange={(event) => setRequestedChanges(event.target.value)} /></FormField>}{status === 'rejected' && <FormField label={locale.t('review.rejectionReason')} required><textarea rows="6" value={rejectionReason} onChange={(event) => setRejectionReason(event.target.value)} /></FormField>}{status === 'verified' && <FormField label={locale.t('review.expiresAt')}><input type="date" value={expiresAt} onChange={(event) => setExpiresAt(event.target.value)} /></FormField>}<button className="button button-primary button-block" type="button" disabled={review.isPending || (status === 'changes_requested' && !requestedChanges.trim()) || (status === 'rejected' && !rejectionReason.trim())} onClick={() => review.mutate()}>{review.isPending ? <><InlineLoader /> {locale.t('review.confirming')}</> : locale.t('review.confirm')}</button></aside></div></div>
}
