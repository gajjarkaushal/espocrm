# Referval Network Partners

EspoCRM extension that adds the Network Partners section (status, groups, list and board views).
Install `../network-partners-1.0.0.zip` under Administration > Extensions.

Change the groups or statuses in Administration > Entity Manager > Network Partner > Fields; those edits
are kept in `custom/Espo/Custom` and survive an update of this extension. If a group is renamed, change it
in `contact.php` and `join-our-network.html` of the website too.

The website form uses the API user `website-partner-form`, whose role may only create Network Partners.
