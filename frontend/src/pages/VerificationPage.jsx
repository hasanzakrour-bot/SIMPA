import { useMutation, useQuery } from '@tanstack/react-query'
import { useMemo, useState } from 'react'
import { Alert, EmptyState, FormField, InlineLoader, PageHeader, PageLoader, StatusBadge } from '../components/Ui'
import { useAuth } from '../contexts/AuthContext'
import { useLocale } from '../contexts/LocaleContext'
import { queryClient } from '../app/queryClient'
import { getApiError } from '../services/apiClient'
import { verificationService } from '../services/verificationService'
import { downloadBlob } from '../utils/payload'

const documentTypeValues = ['national_id_front', 'national_id_back', 'passport', 'proof_of_address', 'commercial_registration', 'authorization_letter', 'investment_capacity_proof', 'other']

export function VerificationPage() {
  const auth = useAuth()
  const locale = useLocale()
  const availableTypes = useMemo(() => auth.hasRole('startup_owner') ? ['identity', 'startup_owner'] : ['identity', 'investor', 'organization'], [auth])
  const [type, setType] = useState('identity')
  const [documentType, setDocumentType] = useState('national_id_front')
  const [file, setFile] = useState(null)
  const [notes, setNotes] = useState('')
  const [legalName, setLegalName] = useState('')
  const [registrationNumber, setRegistrationNumber] = useState('')
  const [message, setMessage] = useState('')
  const [error, setError] = useState('')

  const verification = useQuery({ queryKey: ['verification', type], queryFn: () => verificationService.get(type) })
  const refresh = (data) => { queryClient.setQueryData(['verification', type], data); setError('') }
  const upload = useMutation({ mutationFn: () => verificationService.upload(type, documentType, file), onSuccess: async () => { setFile(null); setMessage(locale.t('verification.uploadSuccess')); await queryClient.invalidateQueries({ queryKey: ['verification', type] }) }, onError: (err) => setError(getApiError(err)) })
  const submit = useMutation({ mutationFn: () => verificationService.submit(type, { legal_name: legalName || null, registration_number: registrationNumber || null, notes: notes || null }), onSuccess: (data) => { refresh(data); setMessage(locale.t('verification.submittedSuccess')) }, onError: (err) => setError(getApiError(err)) })
  const remove = useMutation({ mutationFn: verificationService.removeDocument, onSuccess: async () => { setMessage(locale.t('verification.deleteSuccess')); await queryClient.invalidateQueries({ queryKey: ['verification', type] }) }, onError: (err) => setError(getApiError(err)) })

  const download = async (document) => {
    try { downloadBlob(await verificationService.downloadDocument(document.id), document.original_name) } catch (err) { setError(getApiError(err, locale.t('verification.downloadError'))) }
  }

  if (verification.isLoading) return <PageLoader />
  const data = verification.data
  const editable = !['pending', 'under_review', 'verified', 'suspended'].includes(data?.status)

  return <div className="page-stack"><PageHeader eyebrow={locale.t('verification.eyebrow')} title={locale.t('verification.title')} description={locale.t('verification.description')} />
    <div className="tabs">{availableTypes.map((item) => <button key={item} className={type === item ? 'active' : ''} type="button" onClick={() => { setType(item); setMessage(''); setError('') }}>{locale.t(`verification.types.${item}`)}</button>)}</div>
    <section className="content-card"><div className="verification-head"><div><span>{locale.t('verification.currentStatus')}</span><StatusBadge status={data?.status} /></div><div><span>{locale.t('verification.submittedAt')}</span><strong>{data?.submitted_at ? locale.formatDate(data.submitted_at) : locale.t('verification.notSubmittedYet')}</strong></div></div>
      {data?.requested_changes && <Alert type="warning">{locale.t('verification.requestedChanges', { value: data.requested_changes })}</Alert>}
      {data?.rejection_reason && <Alert type="error">{locale.t('verification.rejectionReason', { value: data.rejection_reason })}</Alert>}
      <Alert type="success" onClose={() => setMessage('')}>{message}</Alert><Alert type="error" onClose={() => setError('')}>{error}</Alert>
      <div className="verification-grid"><div><div className="card-heading"><div><h2>{locale.t('verification.documents')}</h2><p>{locale.t('verification.fileRules')}</p></div></div>{data?.documents?.length ? <div className="document-list">{data.documents.map((document) => <article className="document-row" key={document.id}><div><strong>{document.original_name}</strong><span>{locale.t(`verification.documentsTypes.${document.document_type}`, { defaultValue: document.document_type })} · {(document.size_bytes / 1024).toFixed(1)} KB</span></div><div><button className="text-button" type="button" onClick={() => download(document)}>{locale.t('common.download')}</button>{editable && <button className="text-button danger" type="button" onClick={() => remove.mutate(document.id)}>{locale.t('common.delete')}</button>}</div></article>)}</div> : <EmptyState title={locale.t('verification.noDocuments')} description={locale.t('verification.noDocumentsDescription')} />}
        {editable && <div className="upload-panel"><FormField label={locale.t('verification.documentType')}><select value={documentType} onChange={(event) => setDocumentType(event.target.value)}>{documentTypeValues.map((value) => <option key={value} value={value}>{locale.t(`verification.documentsTypes.${value}`)}</option>)}</select></FormField><FormField label={locale.t('verification.file')}><input type="file" accept=".pdf,.jpg,.jpeg,.png" onChange={(event) => setFile(event.target.files?.[0] || null)} /></FormField><button className="button button-secondary" disabled={!file || upload.isPending} type="button" onClick={() => upload.mutate()}>{upload.isPending ? <><InlineLoader /> {locale.t('verification.uploading')}</> : locale.t('verification.upload')}</button></div>}</div>
        <div className="submit-panel"><h2>{locale.t('verification.submitTitle')}</h2><p>{locale.t('verification.submitDescription')}</p><FormField label={locale.t('verification.legalName')}><input value={legalName} disabled={!editable} onChange={(event) => setLegalName(event.target.value)} /></FormField><FormField label={locale.t('verification.registrationNumber')}><input value={registrationNumber} disabled={!editable} onChange={(event) => setRegistrationNumber(event.target.value)} /></FormField><FormField label={locale.t('verification.notes')}><textarea rows="5" value={notes} disabled={!editable} onChange={(event) => setNotes(event.target.value)} /></FormField><button className="button button-primary button-block" type="button" disabled={!editable || !data?.documents?.length || submit.isPending} onClick={() => submit.mutate()}>{submit.isPending ? <><InlineLoader /> {locale.t('verification.submitting')}</> : editable ? locale.t('verification.submit') : locale.t('verification.locked')}</button></div></div>
    </section></div>
}
