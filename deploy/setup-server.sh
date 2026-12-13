#!/bin/bash
# One-time setup of a fresh Ubuntu 24.04 VPS (Contabo), run as root from your machine:
#
#   ssh root@<IP> 'bash -s' -- "$(cat ~/.ssh/portfolio-deploy.pub)" < deploy/setup-server.sh
#
# Installs Docker, a firewall (ufw), fail2ban and automatic security updates, creates the user
# `deploy` (your SSH key from root + the GitHub Actions key) and /srv/portfolio. Root and password
# logins are switched off only if `deploy` ends up with your own key, so you cannot lock yourself out.
# Safe to run again.
set -euo pipefail

deploy_key=${1:?usage: setup-server.sh "<GitHub Actions deploy public key>" ["<your public key>"]}
own_key=${2:-}
export DEBIAN_FRONTEND=noninteractive

echo '→ Packages'
apt-get update -q
apt-get upgrade -yq
apt-get install -yq ca-certificates curl fail2ban rsync sudo ufw unattended-upgrades

echo '→ Docker'
if ! command -v docker > /dev/null; then
    install -m 0755 -d /etc/apt/keyrings
    curl -fsSL https://download.docker.com/linux/ubuntu/gpg -o /etc/apt/keyrings/docker.asc
    chmod a+r /etc/apt/keyrings/docker.asc
    # shellcheck disable=SC1091
    echo "deb [arch=$(dpkg --print-architecture) signed-by=/etc/apt/keyrings/docker.asc] https://download.docker.com/linux/ubuntu $(. /etc/os-release && echo "$VERSION_CODENAME") stable" \
        > /etc/apt/sources.list.d/docker.list
    apt-get update -q
    apt-get install -yq docker-ce docker-ce-cli containerd.io docker-buildx-plugin docker-compose-plugin
fi

echo '→ User deploy'
if ! id deploy > /dev/null 2>&1; then
    # UID 1000 = www-data in the app image, so files in storage/ belong to the same user on both sides.
    if getent passwd 1000 > /dev/null; then
        useradd -m -s /bin/bash deploy
    else
        useradd -m -s /bin/bash -u 1000 deploy
    fi
fi
usermod -aG sudo,docker deploy
echo 'deploy ALL=(ALL) NOPASSWD:ALL' > /etc/sudoers.d/deploy
chmod 440 /etc/sudoers.d/deploy

install -d -m 700 -o deploy -g deploy /home/deploy/.ssh
keys=/home/deploy/.ssh/authorized_keys
{
    [ -f "$keys" ] && cat "$keys"
    [ -f /root/.ssh/authorized_keys ] && cat /root/.ssh/authorized_keys
    [ -n "$own_key" ] && echo "$own_key"
    echo "$deploy_key"
} | grep -v '^\s*$' | sort -u > "$keys.new"
mv "$keys.new" "$keys"
chown deploy:deploy "$keys"
chmod 600 "$keys"

echo '→ Shortcuts (dc, artisan)'
cat > /etc/profile.d/portfolio.sh <<'EOF'
alias dc='docker compose -f /srv/portfolio/compose.prod.yaml'
alias artisan='docker compose -f /srv/portfolio/compose.prod.yaml exec app php artisan'
EOF

echo '→ App directory'
install -d -o deploy -g deploy /srv/portfolio
install -d /srv/portfolio/storage/public
chown -R 1000:1000 /srv/portfolio/storage

echo '→ Firewall'
ufw default deny incoming
ufw default allow outgoing
ufw allow OpenSSH
ufw allow 80/tcp
ufw allow 443/tcp
ufw allow 443/udp
ufw --force enable

echo '→ Automatic security updates, fail2ban'
cat > /etc/apt/apt.conf.d/20auto-upgrades <<'EOF'
APT::Periodic::Update-Package-Lists "1";
APT::Periodic::Unattended-Upgrade "1";
EOF
systemctl enable --now fail2ban

echo '→ SSH hardening'
if [ "$(grep -cvF "$deploy_key" "$keys" || true)" -ge 1 ]; then
    # 00- so it wins over provider drop-ins (sshd uses the first value it reads).
    cat > /etc/ssh/sshd_config.d/00-hardening.conf <<'EOF'
PermitRootLogin no
PasswordAuthentication no
KbdInteractiveAuthentication no
EOF
    sshd -t
    systemctl restart ssh
    echo 'Root and password logins are disabled. Log in as: ssh deploy@<IP>'
else
    echo 'WARNING: no personal SSH key found (root has none and none was passed as the 2nd argument).'
    echo 'Root/password login stays ON. Re-run with your public key as the 2nd argument.'
fi

echo 'Done.'
