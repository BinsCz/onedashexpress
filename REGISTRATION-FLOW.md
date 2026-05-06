# Registration Flow Diagram

## 🔄 Seller Registration Flow

```
┌─────────────────────────────────────────────────────────────┐
│                    CUSTOMER/USER                             │
└─────────────────────────────────────────────────────────────┘
                            │
                            ▼
                  ┌──────────────────┐
                  │  Profile Page    │
                  │  /profile/edit   │
                  └──────────────────┘
                            │
                            ▼
              ┌──────────────────────────┐
              │ "Become a Seller" Button │
              └──────────────────────────┘
                            │
                            ▼
          ┌────────────────────────────────────┐
          │  Seller Registration Form          │
          │  /seller/apply                     │
          │                                    │
          │  38 Fields:                        │
          │  • Owner Info (8)                  │
          │  • Store Info (11)                 │
          │  • Documents (6)                   │
          │  • Payout (5)                      │
          │  • Delivery (4)                    │
          │  • Agreements (2)                  │
          └────────────────────────────────────┘
                            │
                            ▼
                  ┌──────────────────┐
                  │ Submit (POST)    │
                  └──────────────────┘
                            │
                            ▼
          ┌────────────────────────────────────┐
          │  Status: PENDING                   │
          │  Shown on Profile Page             │
          └────────────────────────────────────┘
                            │
                            ▼
┌─────────────────────────────────────────────────────────────┐
│                         ADMIN                                │
└─────────────────────────────────────────────────────────────┘
                            │
                            ▼
          ┌────────────────────────────────────┐
          │  Seller Applications List          │
          │  /admin/seller-applications        │
          │  Filter: Pending/Approved/Rejected │
          └────────────────────────────────────┘
                            │
                            ▼
          ┌────────────────────────────────────┐
          │  View Application Details          │
          │  /admin/seller-applications/{id}   │
          │                                    │
          │  Shows all 38 fields organized     │
          │  by sections with documents        │
          └────────────────────────────────────┘
                            │
                            ▼
              ┌──────────────────────────┐
              │   Admin Decision         │
              │                          │
              │  ✅ APPROVE              │
              │  • User role → Seller    │
              │  • Create Shop           │
              │  • Status → Approved     │
              │                          │
              │  ❌ DECLINE              │
              │  • Add admin note        │
              │  • Status → Rejected     │
              └──────────────────────────┘
                            │
                            ▼
          ┌────────────────────────────────────┐
          │  User Notified                     │
          │  Status shown on profile           │
          └────────────────────────────────────┘
```

## 🚴 Rider Registration Flow

```
┌─────────────────────────────────────────────────────────────┐
│                    CUSTOMER/USER                             │
└─────────────────────────────────────────────────────────────┘
                            │
                            ▼
                  ┌──────────────────┐
                  │  Profile Page    │
                  │  /profile/edit   │
                  └──────────────────┘
                            │
                            ▼
              ┌──────────────────────────┐
              │ "Become a Rider" Button  │
              └──────────────────────────┘
                            │
                            ▼
          ┌────────────────────────────────────┐
          │  Rider Registration Form           │
          │  /profile/rider-application        │
          │                                    │
          │  Sections:                         │
          │  • Personal Info                   │
          │  • Contact Info                    │
          │  • Identification (with uploads)   │
          │  • Vehicle Info                    │
          │  • Emergency Contact               │
          │  • Work Preferences                │
          └────────────────────────────────────┘
                            │
                            ▼
                  ┌──────────────────┐
                  │ Submit (POST)    │
                  └──────────────────┘
                            │
                            ▼
          ┌────────────────────────────────────┐
          │  Status: PENDING                   │
          │  Shown on Profile Page             │
          └────────────────────────────────────┘
                            │
                            ▼
┌─────────────────────────────────────────────────────────────┐
│                         ADMIN                                │
└─────────────────────────────────────────────────────────────┘
                            │
                            ▼
          ┌────────────────────────────────────┐
          │  Rider Applications List           │
          │  /admin/rider-applications         │
          └────────────────────────────────────┘
                            │
                            ▼
          ┌────────────────────────────────────┐
          │  View Application Details          │
          │  /admin/rider-applications/{id}    │
          │                                    │
          │  Shows all rider info with         │
          │  ID images preview                 │
          └────────────────────────────────────┘
                            │
                            ▼
              ┌──────────────────────────┐
              │   Admin Decision         │
              │                          │
              │  ✅ APPROVE              │
              │  • User role → Rider     │
              │  • Status → Approved     │
              │  • Set approved_at       │
              │                          │
              │  ❌ DECLINE              │
              │  • Add rejection reason  │
              │  • Status → Rejected     │
              └──────────────────────────┘
                            │
                            ▼
          ┌────────────────────────────────────┐
          │  User Notified                     │
          │  Status shown on profile           │
          │  Can access rider dashboard        │
          └────────────────────────────────────┘
```

## 🎯 Key Features

### For Users:
- ✅ Single comprehensive form
- ✅ File upload support (images & PDFs)
- ✅ Real-time validation
- ✅ Status tracking on profile
- ✅ Clear feedback messages

### For Admins:
- ✅ Organized application view
- ✅ All information in one place
- ✅ Document preview/download
- ✅ Approve/Decline with notes
- ✅ Filter by status
- ✅ Automatic role assignment

## 📱 Access Points

### Customer/User:
1. Login → Profile → "Become a Seller" button
2. Login → Profile → "Become a Rider" button

### Admin:
1. Admin Dashboard → Seller Applications
2. Admin Dashboard → Rider Applications

## 🔐 Security

- ✅ Authentication required
- ✅ Role-based access control
- ✅ File type validation
- ✅ File size limits (5MB images, 10MB documents)
- ✅ CSRF protection
- ✅ Database transactions for approval
