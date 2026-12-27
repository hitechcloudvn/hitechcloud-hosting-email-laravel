<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\HostingEmail\Console;

use Illuminate\Console\Command;

/** Lists the HiTechCloud Hosting & Email endpoints covered by the SDK. */
final class EndpointsCommand extends Command
{
    /** @var list<array{0: string, 1: string, 2: string, 3: string}> */
    public const ENDPOINTS = [
        ['GET', '/certificate', 'sslCertificates->certificate()', ''],
        ['GET', '/certificate/{id}', 'sslCertificates->certificateDetails()', ''],
        ['GET', '/certificate/{id}/crt', 'sslCertificates->certificateCrt()', ''],
        ['GET', '/certificate/order', 'sslCertificates->certificateProducts()', ''],
        ['POST', '/certificate/order', 'sslCertificates->certificateOrder()', 'dangerous'],
        ['GET', '/certificate/order/{product_id}/software', 'sslCertificates->certificateSoftware()', ''],
        ['GET', '/service', 'services->service()', ''],
        ['GET', '/service/{id}', 'services->serviceDetails()', ''],
        ['GET', '/service/{id}/methods', 'services->serviceMethods()', ''],
        ['POST', '/service/{id}/cancel', 'services->serviceCancel()', 'dangerous'],
        ['GET', '/service/{id}/label', 'services->serviceGetLabel()', ''],
        ['POST', '/service/{id}/label', 'services->serviceSetLabel()', ''],
        ['POST', '/service/{id}/renew', 'services->serviceRenew()', 'dangerous'],
        ['GET', '/service/{id}/cycle', 'services->serviceCycle()', ''],
        ['POST', '/service/{id}/cycle', 'services->serviceCycleSet()', ''],
        ['GET', '/service/{id}/reinstall', 'hostingServices->getinstall()', ''],
        ['POST', '/service/{id}/reinstall', 'hostingServices->reinstall()', 'dangerous'],
        ['GET', '/service/{id}/status', 'hostingServices->status()', ''],
        ['POST', '/service/{id}/reset', 'hostingServices->reset()', 'dangerous'],
        ['GET', '/service/{id}/bandwidth', 'hostingServices->bandwidth()', ''],
        ['GET', '/service/{id}/daousign_ssl/status', 'daouSignSsl->status2()', ''],
        ['GET', '/service/{id}/daousign_ssl/dcv-methods', 'daouSignSsl->dcvMethods()', ''],
        ['GET', '/service/{id}/daousign_ssl/certificate', 'daouSignSsl->certificate2()', ''],
        ['GET', '/service/{id}/webnic_ssl/status', 'webNicSsl->status3()', ''],
        ['GET', '/service/{id}/webnic_ssl/dcv-methods', 'webNicSsl->dcvMethods2()', ''],
        ['GET', '/service/{id}/webnic_ssl/certificate', 'webNicSsl->certificate3()', ''],
        ['GET', '/service/{id}/webnic_ssl/auth-info', 'webNicSsl->authInfo()', ''],
        ['GET', '/service/{id}/webnic_ssl/dcv-status', 'webNicSsl->dcvStatus()', ''],
        ['POST', '/service/{id}/webnic_ssl/change-dcv-method', 'webNicSsl->changeDcvMethod()', ''],
        ['POST', '/service/{id}/webnic_ssl/resend-approver-email', 'webNicSsl->resendApproverEmail()', ''],
        ['GET', '/service/{id}/webnic_ssl/csr', 'webNicSsl->decodeCsr()', ''],
        ['POST', '/service/{id}/webnic_ssl/generate-csr', 'webNicSsl->generateCsr()', ''],
        ['GET', '/service/{id}/webnic_ssl_v3/status', 'webNicSslV3->status4()', ''],
        ['GET', '/service/{id}/webnic_ssl_v3/dcv-methods', 'webNicSslV3->dcvMethods3()', ''],
        ['GET', '/service/{id}/webnic_ssl_v3/certificate', 'webNicSslV3->certificate4()', ''],
        ['GET', '/service/{id}/daousign_ssl_v2/status', 'daouSignSslV2->status5()', ''],
        ['GET', '/service/{id}/daousign_ssl_v2/dcv-methods', 'daouSignSslV2->dcvMethods4()', ''],
        ['GET', '/service/{id}/daousign_ssl_v2/certificate', 'daouSignSslV2->certificate5()', ''],
        ['GET', '/service/{id}/htcpmg/config', 'hiTechCloudPmg->config()', ''],
        ['POST', '/service/{id}/htcpmg/domains', 'hiTechCloudPmg->adddomain()', ''],
        ['POST', '/service/{id}/htcpmg/transport', 'hiTechCloudPmg->transport()', ''],
        ['GET', '/service/{id}/htcpmg/stats', 'hiTechCloudPmg->stats()', ''],
    ];

    /** @var string */
    protected $signature = 'hitechcloud:hosting-email:endpoints';

    /** @var string */
    protected $description = 'List the HiTechCloud Hosting & Email API endpoints available through the SDK';

    public function handle(): int
    {
        $this->table(['Method', 'Path', 'SDK call', 'Notes'], self::ENDPOINTS);
        $this->line(\count(self::ENDPOINTS) . ' endpoints. Facade: HiTechCloudHostingEmail::client()->...');

        return self::SUCCESS;
    }
}
