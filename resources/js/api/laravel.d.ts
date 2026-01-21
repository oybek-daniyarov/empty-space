declare namespace App.Data {
export type UserData = {
id: number;
name: string;
email: string;
email_verified_at: string | null;
is_admin: boolean;
invited_by_id: number | null;
created_at: string;
updated_at: string;
};
}
declare namespace App.Data.Auth {
export type ForgotPasswordData = {
email: string;
};
export type LoginData = {
email: string;
password: string;
remember: boolean;
};
export type RegisterData = {
name: string;
email: string;
password: string;
};
export type ResetPasswordData = {
token: string;
email: string;
password: string;
};
}
declare namespace App.Data.Invite {
export type AcceptInviteData = {
token: string;
name: string;
password: string;
};
export type CreateInviteData = {
email: string;
};
export type InviteData = {
id: number;
email: string;
status: string;
expires_at: string;
accepted_at: string | null;
inviter: App.Data.UserData | null;
created_at: string;
};
}
declare namespace App.Enums {
export type InviteStatus = 'pending' | 'accepted' | 'expired';
}
