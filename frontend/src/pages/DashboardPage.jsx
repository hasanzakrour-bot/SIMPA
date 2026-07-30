import { useQuery } from '@tanstack/react-query'
import { Link } from 'react-router-dom'
import { CompletionBar, PageHeader, PageLoader, StatusBadge } from '../components/Ui'
import { useAuth } from '../contexts/AuthContext'
import { useLocale } from '../contexts/LocaleContext'
import { profileService } from '../services/profileService'
import { verificationService } from '../services/verificationService'

export function DashboardPage() {
  const auth = useAuth()
  const locale = useLocale()
  const isOwner = auth.hasRole('startup_owner')
  const isInvestor = auth.hasRole('investor')
  const isParticipant = isOwner || isInvestor

  const common = useQuery({ queryKey: ['profile', 'common'], queryFn: profileService.getCommon, enabled: isParticipant })
  const roleProfile = useQuery({ queryKey: ['profile', isOwner ? 'startup-owner' : 'investor'], queryFn: isOwner ? profileService.getStartupOwner : profileService.getInvestor, enabled: isParticipant })
  const verification = useQuery({ queryKey: ['verification', 'identity'], queryFn: () => verificationService.get('identity'), enabled: isParticipant })

  if (isParticipant && (common.isLoading || roleProfile.isLoading || verification.isLoading)) return <PageLoader />

  const space = isOwner ? locale.t('dashboard.ownerSpace') : isInvestor ? locale.t('dashboard.investorSpace') : auth.hasRole('reviewer') ? locale.t('dashboard.reviewSpace') : locale.t('dashboard.adminSpace')
  const roleProfilePath = isOwner ? '/app/startup-owner-profile' : '/app/investor-profile'

  return <div className="page-stack">
    <PageHeader eyebrow={locale.t('dashboard.eyebrow')} title={locale.t('dashboard.welcome', { name: auth.user?.name })} description={locale.t('dashboard.description', { space })} />
    {isParticipant ? <>
      <section className="summary-grid">
        <article className="summary-card"><span>{locale.t('dashboard.commonProfile')}</span><strong>{common.data?.completion_percentage || 0}%</strong><CompletionBar value={common.data?.completion_percentage} label={locale.t('common.completionRate')} /><Link to="/app/profile">{locale.t('dashboard.completeInfo')}</Link></article>
        <article className="summary-card"><span>{isOwner ? locale.t('dashboard.ownerProfile') : locale.t('dashboard.investorProfile')}</span><strong>{roleProfile.data?.completion_percentage || 0}%</strong><CompletionBar value={roleProfile.data?.completion_percentage} label={locale.t('common.completionRate')} /><Link to={roleProfilePath}>{locale.t('dashboard.completeSpecialized')}</Link></article>
        <article className="summary-card"><span>{locale.t('dashboard.verificationStatus')}</span><div className="status-card-value"><StatusBadge status={verification.data?.status} /></div><p>{locale.t('dashboard.verificationRequired')}</p><Link to="/app/verification">{locale.t('dashboard.manageDocuments')}</Link></article>
      </section>
      <section className="content-card"><div className="card-heading"><div><span className="eyebrow">{locale.t('dashboard.nextActionsEyebrow')}</span><h2>{locale.t('dashboard.nextActions')}</h2></div></div><div className="task-list"><div className="task-item"><span className={common.data?.completion_percentage === 100 ? 'task-done' : ''}>1</span><div><strong>{locale.t('dashboard.task1')}</strong><p>{locale.t('dashboard.task1Description')}</p></div><Link to="/app/profile">{locale.t('dashboard.openProfile')}</Link></div><div className="task-item"><span className={roleProfile.data?.completion_percentage === 100 ? 'task-done' : ''}>2</span><div><strong>{locale.t('dashboard.task2')}</strong><p>{isOwner ? locale.t('dashboard.task2OwnerDescription') : locale.t('dashboard.task2InvestorDescription')}</p></div><Link to={roleProfilePath}>{locale.t('dashboard.openSection')}</Link></div><div className="task-item"><span className={verification.data?.status === 'verified' ? 'task-done' : ''}>3</span><div><strong>{locale.t('dashboard.task3')}</strong><p>{locale.t('dashboard.task3Description')}</p></div><Link to="/app/verification">{locale.t('dashboard.startVerification')}</Link></div></div></section>
    </> : <section className="summary-grid"><article className="summary-card"><span>{locale.t('dashboard.currentRole')}</span><strong>{auth.hasRole('reviewer') ? locale.t('roles.reviewer') : locale.t('roles.super_admin')}</strong><p>{locale.t('dashboard.adminDescription')}</p>{auth.can('verifications.manage') && <Link to="/app/admin/verifications">{locale.t('dashboard.openReviewQueue')}</Link>}</article><article className="summary-card"><span>{locale.t('dashboard.accountStatus')}</span><div className="status-card-value"><StatusBadge status={auth.user?.status} /></div><p>{locale.t('dashboard.accountPermissionDescription')}</p></article></section>}
    <section className="phase-banner"><div><span className="eyebrow">{locale.t('dashboard.phaseEyebrow')}</span><h2>{locale.t('dashboard.phaseTitle')}</h2><p>{locale.t('dashboard.phaseDescription')}</p></div><span className="phase-number">02</span></section>
  </div>
}
